/* ============================================================================
   OPTIMIZACIÓN MÓDULO SEGUIMIENTO DE VISITAS
   - NO modifica ni elimina objetos existentes (v_gestion_visitas_zonas /_V2 siguen igual).
   - Crea una función con rango de fechas que reemplaza a la vista V2 en los reportes
     (Ejecutivos, Televendedores, Transferencistas).
   - Probar primero en un ambiente de pruebas y comparar con la V2 (ver consulta de
     validación al final) antes de cambiar el modelo PHP.
   ============================================================================ */

/* ---------------------------------------------------------------------------
   1) ÍNDICES
   Verificar antes con: EXEC sp_helpindex 'T_PEDIDOS'  (no se tiene su DDL; puede
   que ya exista uno equivalente).
   --------------------------------------------------------------------------- */

-- Visitas por rango de fecha (reportes por zona y reporte de retroalimentación).
-- Hoy ningún índice empieza por FECHA_VISITA.
IF NOT EXISTS (SELECT 1 FROM sys.indexes WHERE name = 'IX_T_VISITAS_VENDEDOR_FECHA_VISITA' AND object_id = OBJECT_ID('dbo.T_VISITAS_VENDEDOR'))
  CREATE NONCLUSTERED INDEX IX_T_VISITAS_VENDEDOR_FECHA_VISITA ON dbo.T_VISITAS_VENDEDOR (FECHA_VISITA)
  INCLUDE (ID_USUARIO, CODIGO_SAP_CLI, ESTADO_VISITA, FECHA_INI_GESTION, FECHA_VISITO,
           REVISION_VENTAS, REVISION_CARTERA, REVISION_JURIDICA,
           ID_USR_VENTAS, ID_USR_CARTERA, ID_USR_JURIDICA,
           FH_REV_VENTAS, FH_REV_CARTERA, FH_REV_JURIDICA)
  WITH (FILLFACTOR = 85);
GO

-- Pedidos por fecha: base de los agregados de pedidos / adicionales.
IF NOT EXISTS (SELECT 1 FROM sys.indexes WHERE name = 'IX_T_PEDIDOS_FECHA_SEGUIMIENTO' AND object_id = OBJECT_ID('dbo.T_PEDIDOS'))
  CREATE NONCLUSTERED INDEX IX_T_PEDIDOS_FECHA_SEGUIMIENTO ON dbo.T_PEDIDOS (FECHA_PEDIDO)
  INCLUDE (USUARIO, CODIGO_SAP, VALOR, CLASE)
  WITH (FILLFACTOR = 85);
GO

/* ---------------------------------------------------------------------------
   2) FUNCIÓN (reemplazo de v_gestion_visitas_zonas_V2 con rango de fechas)
   Cambios frente a la V2:
   - Recibe el rango: los agregados de pedidos/facturación se calculan solo sobre ese
     rango y no sobre toda la historia de T_PEDIDOS / V_FACTURACION.
   - Los "adicionales" se calculan UNA vez por organización-zona-día (agregado previo)
     en lugar de una subconsulta correlacionada por cada visita.
   - valor_pedidos_adicionales se asigna solo a la primera visita del usuario en esa
     zona y día; así los reportes usan SUM() normal y se elimina SUM(DISTINCT), que
     descartaba montos repetidos y ceros.
   - canal_distribucion se compara como texto ('10') porque la columna es varchar(2);
     con el entero 10 SQL Server convierte la columna y no usa índices.
   - Se quita el join a T_TERCEROS dentro de los adicionales (es 1:1 por clave y no
     aporta columnas).
   Se mantiene la regla de la V2: los adicionales incluyen pedidos de cualquier usuario
   (la V1 excluía los del propio usuario con pa.usuario <> u.login).
   --------------------------------------------------------------------------- */
IF OBJECT_ID('dbo.fn_gestion_visitas_zonas', 'IF') IS NOT NULL
  DROP FUNCTION dbo.fn_gestion_visitas_zonas;
GO

CREATE FUNCTION dbo.fn_gestion_visitas_zonas (@fi DATE, @ff DATE)
RETURNS TABLE
AS
RETURN
  WITH ped AS (            -- pedidos del usuario al cliente en el día
      SELECT USUARIO, CODIGO_SAP, CAST(FECHA_PEDIDO AS DATE) AS FECHA,
             COUNT(*) AS cantidad_pedidos, SUM(VALOR) AS valor_pedidos
      FROM dbo.T_PEDIDOS
      WHERE FECHA_PEDIDO >= @fi AND FECHA_PEDIDO < DATEADD(DAY, 1, @ff)
      GROUP BY USUARIO, CODIGO_SAP, CAST(FECHA_PEDIDO AS DATE)
  ),
  fac AS (                 -- facturación del usuario al cliente en el día
      SELECT f.USUARIO, f.CODIGO_SAP, CAST(f.FECHA_PEDIDO AS DATE) AS FECHA,
             SUM(f.P_NETO) AS valor_facturado
      FROM dbo.V_FACTURACION f
      WHERE f.FECHA_PEDIDO >= @fi AND f.FECHA_PEDIDO < DATEADD(DAY, 1, @ff)
      GROUP BY f.USUARIO, f.CODIGO_SAP, CAST(f.FECHA_PEDIDO AS DATE)
  ),
  adi AS (                 -- pedidos de la zona en el día (excluye clases ZPWL/ZPWV)
      SELECT oo.ORGANIZACION_VENTAS, oo.ZONA_VENTAS, CAST(pp.FECHA_PEDIDO AS DATE) AS FECHA,
             SUM(pp.VALOR) AS valor
      FROM dbo.T_PEDIDOS pp
      INNER JOIN dbo.T_TERCEROS_ORGANIZACION oo
              ON oo.CODIGO_SAP = pp.CODIGO_SAP AND oo.CANAL_DISTRIBUCION = '10'
      WHERE pp.FECHA_PEDIDO >= @fi AND pp.FECHA_PEDIDO < DATEADD(DAY, 1, @ff)
        AND pp.CLASE NOT IN ('ZPWL', 'ZPWV')
      GROUP BY oo.ORGANIZACION_VENTAS, oo.ZONA_VENTAS, CAST(pp.FECHA_PEDIDO AS DATE)
  ),
  base AS (
      SELECT u.ROLES_ID AS roles_id,
             u.NOMBRES  AS nombres,
             v.FECHA_VISITA AS fecha_visita,
             z.ZONA_VENTAS  AS zona_ventas,
             z.ZONA_DESCRIPCION AS zona_descripcion,
             v.ESTADO_VISITA AS estado_visita,
             v.FECHA_INI_GESTION AS fecha_ini_gestion,
             v.FECHA_VISITO AS fecha_fin_gestion,
             v.CODIGO_SAP_CLI AS codigo_sap_cli,
             u.[LOGIN] AS usuario,
             u.ID AS usuario_id,
             u.ESTADO AS estado,
             ISNULL(pd.cantidad_pedidos, 0) AS cantidad_pedidos,
             ISNULL(pd.valor_pedidos, 0)    AS valor_pedidos,
             ISNULL(f.valor_facturado, 0)   AS valor_facturado,
             o.ORGANIZACION_VENTAS AS organizacion_ventas,
             ISNULL(a.valor, 0) AS adicionales_zona_dia,
             ROW_NUMBER() OVER (PARTITION BY u.ID, o.ZONA_VENTAS, CAST(v.FECHA_INI_GESTION AS DATE)
                                ORDER BY v.FECHA_INI_GESTION, v.ID) AS rn
      FROM dbo.T_VISITAS_VENDEDOR v
      INNER JOIN dbo.T_USUARIOS u ON u.ID = v.ID_USUARIO
      LEFT JOIN dbo.T_TERCEROS_ORGANIZACION o
             ON o.CODIGO_SAP = v.CODIGO_SAP_CLI
            AND o.CANAL_DISTRIBUCION = '10'
            AND o.OFICINA_VENTAS = u.OFICINA_VENTAS
      LEFT JOIN dbo.T_ZONAS_VENTAS z ON z.ZONA_VENTAS = o.ZONA_VENTAS
      LEFT JOIN ped pd ON pd.USUARIO = u.[LOGIN] AND pd.FECHA = CAST(v.FECHA_VISITA AS DATE) AND pd.CODIGO_SAP = v.CODIGO_SAP_CLI
      LEFT JOIN fac f  ON f.USUARIO  = u.[LOGIN] AND f.FECHA  = CAST(v.FECHA_VISITA AS DATE) AND f.CODIGO_SAP  = v.CODIGO_SAP_CLI
      LEFT JOIN adi a  ON a.ORGANIZACION_VENTAS = o.ORGANIZACION_VENTAS AND a.ZONA_VENTAS = o.ZONA_VENTAS
                      AND a.FECHA = CAST(v.FECHA_INI_GESTION AS DATE)
      WHERE v.FECHA_VISITA >= @fi AND v.FECHA_VISITA < DATEADD(DAY, 1, @ff)
  )
  SELECT roles_id, nombres, fecha_visita, zona_ventas, zona_descripcion, estado_visita,
         fecha_ini_gestion, fecha_fin_gestion, codigo_sap_cli, usuario, usuario_id, estado,
         cantidad_pedidos, valor_pedidos, valor_facturado, organizacion_ventas,
         CASE WHEN rn = 1 THEN adicionales_zona_dia ELSE 0 END AS valor_pedidos_adicionales
  FROM base;
GO

/* ---------------------------------------------------------------------------
   3) VALIDACIÓN (ejecutar y comparar antes de cambiar el PHP)
   Las columnas de visitas/pedidos/facturado deben coincidir. valor_pedidos_adicionales
   debe ser >= al de los reportes actuales, porque SUM(DISTINCT) lo subestimaba.
   --------------------------------------------------------------------------- */
/*
DECLARE @fi DATE = '2026-11-01', @ff DATE = '2026-11-30';

SELECT 'V2' AS origen, usuario_id, zona_ventas,
       SUM(valor_pedidos) pedidos, SUM(valor_facturado) facturado,
       SUM(DISTINCT valor_pedidos_adicionales) adicionales
FROM dbo.v_gestion_visitas_zonas_V2
WHERE CAST(fecha_visita AS DATE) BETWEEN @fi AND @ff
GROUP BY usuario_id, zona_ventas
UNION ALL
SELECT 'FN', usuario_id, zona_ventas,
       SUM(valor_pedidos), SUM(valor_facturado), SUM(valor_pedidos_adicionales)
FROM dbo.fn_gestion_visitas_zonas(@fi, @ff)
GROUP BY usuario_id, zona_ventas
ORDER BY usuario_id, zona_ventas, origen;
*/

/* ---------------------------------------------------------------------------
   4) ÍNDICES REDUNDANTES EN T_USUARIOS / T_TERCEROS_ORGANIZACION (solo diagnóstico)
   Varios índices tienen las mismas claves (p.ej. IX_T_USUARIOS_CBM_003 / 008 / 014).
   Cada INSERT/UPDATE los mantiene todos. Revisar uso antes de eliminar alguno.
   --------------------------------------------------------------------------- */
/*
SELECT OBJECT_NAME(i.object_id) AS tabla, i.name AS indice,
       s.user_seeks, s.user_scans, s.user_lookups, s.user_updates
FROM sys.indexes i
LEFT JOIN sys.dm_db_index_usage_stats s
       ON s.object_id = i.object_id AND s.index_id = i.index_id AND s.database_id = DB_ID()
WHERE i.object_id IN (OBJECT_ID('dbo.T_USUARIOS'), OBJECT_ID('dbo.T_TERCEROS_ORGANIZACION'), OBJECT_ID('dbo.T_VISITAS_VENDEDOR'))
ORDER BY tabla, s.user_updates DESC;
*/
