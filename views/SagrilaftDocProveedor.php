<div class="panel with-nav-tabs panel-info">
  <div class="panel-heading">
    <ul class="nav nav-tabs">
      <li class="active"><a href="#dvCrear" data-toggle="tab">Cargar documentos</a></li>
      <li class=""><a href="#dvListar" data-toggle="tab">Listar documentos</a></li>
    </ul>
  </div>
  <div class="panel-body">
    <div class="tab-content">
      <div class="tab-pane fade in active" id="dvCrear">
        <table class="form" width="100%" >
          <thead>
            <tr>
              <td colspan="2"><div class="alert alert-warning" role="alert"> <span class="glyphicon glyphicon-info-sign" aria-hidden="true"></span> ADMINISTRACIÓN DE DOCUMENTOS RELACIONADOS - PROVEEDOR </div></td>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><table width="100%">
                  <thead>
                    <tr>
                      <th colspan="2">BÚSQUEDA DE TERCERO</th>
                    </tr>
                  </thead>
                  <tr>
                    <td>Búsqueda de cliente (Código SAP)</td>
                    <td><input type="text" class="form-control form-cliente" id="txtBusquedaTercero" autocomplete="off"></td>
                  </tr>
                  <tr>
                    <td>Codigo SAP <b class="alert-danger">(*)</b></td>
                    <td><input type="text" class="form-control form-cliente" id="txtCodigoSAP" readonly>
                      <input type="hidden" class="form-control form-cliente" id="txtOficina" readonly></td>
                  </tr>
                  <tr>
                    <td>Tipo Documento</td>
                    <td><input type="text" class="form-control form-cliente" id="txtTipoDocumento" readonly></td>
                  </tr>
                  <tr>
                    <td>Numero Documento</td>
                    <td><input type="text" class="form-control form-cliente" id="txtNumeroDocumento" readonly></td>
                  </tr>
                  <tr>
                    <td>Nombres</td>
                    <td><input type="text" class="form-control form-cliente" id="txtNombres" readonly></td>
                  </tr>
                  <tr>
                    <td>Regional</td>
                    <td><input type="text" class="form-control form-cliente" id="txtRegional" readonly></td>
                  </tr>
                  <tr>
                    <td>Fecha creación</td>
                    <td><input type="text" class="form-control form-cliente" id="txtFechaCreacion" readonly></td>
                  </tr>
                </table></td>
              <td><table width="100%">
                  <thead>
                    <tr>
                      <th colspan="2">DOCUMENTOS ADJUNTOS</th>
                    </tr>
                  </thead>
                  <tr>
                    <td>Resultado de la consulta de la lista restrictiva <b class="alert-danger">(*)</b></td>
                    <td><input type="file" class="form-control form-cliente" id="file1" accept=".pdf"></td>
                  </tr>
                  <tr>
                    <td>PEP</td>
                    <td><input type="file" class="form-control form-cliente" id="file2" accept=".pdf"></td>
                  </tr>
                  <tr>
                    <td>Certificado de participación de accionistas</td>
                    <td><input type="file" class="form-control form-cliente" id="file3" accept=".pdf"></td>
                  </tr>
                  <tr>
                    <td>Carta SAGRILAFT <b class="alert-danger">(*)</b></td>
                    <td><input type="file" class="form-control form-cliente" id="file4" accept=".pdf"></td>
                  </tr>
                  <tr>
                    <td>Tratamiento de datos personales, que va en la solicitud de crédito <b class="alert-danger">(*)</b></td>
                    <td><input type="file" class="form-control form-cliente" id="file5" accept=".pdf"></td>
                  </tr>
                  <tr>
                    <td colspan="2"><hr></td>
                  </tr>
                  <tr>
                    <td colspan="2"><button type="button" class="btn btn-default" aria-label="Left Align" id="btn-guardar-cliente"> <span class="glyphicon glyphicon-floppy-disk" aria-hidden="true"></span> Guardar </button>
                      <button type="button" class="btn btn-default" aria-label="Left Align" id="btn-limpiar-cliente"> <span class="glyphicon glyphicon-file" aria-hidden="true"></span> Limpiar</button>
                      </td>
                  </tr>
                </table></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="tab-pane fade in " id="dvListar">
        <table class="form" width="100%">
          <tbody>
            <tr>
              <td><input type="text" placeholder="Filtro de búsqueda" size="40" class="form-control" id="filtro" name="filtro" autocomplete="off"></td>
              <td><button type="button" class="btn btn-default" aria-label="Left Align" id="btn-consultar-cliente"> <span class="glyphicon glyphicon-send" aria-hidden="true"></span> Consultar</button></td>
            </tr>
          </tbody>
        </table>
        <div id="result"></div>
      </div>
    </div>
  </div>
</div>
</br>
<div id="ModalPDF" class="modal fade bd-example-modal-lg" role="dialog">
  <div class="modal-dialog modal-lg"> 
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title" id="modal-tittle-pdf"></h4>
      </div>
      <div class="modal-body pre-scrollable" id="modal-body-pdf"> </div>
      <div class="modal-footer">
        <div class="btn-group" role="group" aria-label="...">
          <button type="button" class="btn btn-info btn-sm" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript" src="../controllers/SagrilaftDocProveedor.js?<?php  echo(rand()); ?>"></script> 