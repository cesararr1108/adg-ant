const LINK_RJD = '../models/RolesJefesDirectos.php';
let puedeEditarRJD = false;

const escRJD = (t) => $('<div>').text(t == null ? '' : String(t)).html();

const cargarRolesRJD = async () => {
  try {
    const roles = await enviarPeticion({ link: LINK_RJD, op: 'listar-roles' });
    let opts = '<option value="">Seleccionar</option>';
    roles.forEach(r => { opts += `<option value="${r.ID}">${escRJD(r.TITULO)}</option>`; });
    $('#rol, #rol-jefe').html(opts).select2({ width: '100%' });
  } catch (error) {
    console.error(error);
    Swal.fire('Error', 'No fue posible cargar los roles', 'error');
  }
};

const listarRelacionesRJD = async () => {
  try {
    const datos = await enviarPeticion({ link: LINK_RJD, op: 'listar' });
    const filtro = $.trim($('#filtro').val()).toUpperCase();
    const filas = datos.filter(d => !filtro || (d.ROL + ' ' + d.JEFE).toUpperCase().indexOf(filtro) >= 0);

    if (filas.length === 0) {
      $('#result').html('<div class="alert alert-warning">Sin relaciones registradas</div>');
      return;
    }

    let tab = '<table class="table table-sm table-striped"><thead><tr>'
      + '<th>Rol</th><th>Jefe directo (rol)</th><th></th></tr></thead><tbody>';
    filas.forEach(d => {
      tab += `<tr><td>${escRJD(d.ROL)}</td><td>${escRJD(d.JEFE)}</td><td class="text-end">`
        + (puedeEditarRJD
          ? `<button class="btn btn-sm btn-outline-danger" onclick="eliminarRJD(${parseInt(d.ID_ROL)},${parseInt(d.ID_ROL_JEFE)})"><i class="fa fa-trash"></i></button>`
          : '')
        + '</td></tr>';
    });
    tab += '</tbody></table>';
    $('#result').html(tab);
  } catch (error) {
    console.error(error);
  }
};

const asignarRJD = async () => {
  const id_rol = $('#rol').val();
  const id_rol_jefe = $('#rol-jefe').val();
  if (!id_rol || !id_rol_jefe) {
    Swal.fire('Atención', 'Seleccione el rol y su jefe directo', 'warning');
    return;
  }
  try {
    const resp = await enviarPeticion({ link: LINK_RJD, op: 'asignar', id_rol, id_rol_jefe });
    if (resp.ok) {
      Swal.fire('Listo', resp.message, 'success');
      $('#rol-jefe').val('').trigger('change');
      listarRelacionesRJD();
    } else {
      Swal.fire('Atención', resp.message, 'warning');
    }
  } catch (error) {
    console.error(error);
    Swal.fire('Error', 'No fue posible guardar la relación', 'error');
  }
};

const eliminarRJD = async (id_rol, id_rol_jefe) => {
  const c = await Swal.fire({
    title: '¿Eliminar la relación?',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Eliminar',
    cancelButtonText: 'Cancelar'
  });
  if (!c.isConfirmed) return;
  try {
    const resp = await enviarPeticion({ link: LINK_RJD, op: 'eliminar', id_rol, id_rol_jefe });
    if (resp.ok) {
      listarRelacionesRJD();
    } else {
      Swal.fire('Atención', resp.message, 'warning');
    }
  } catch (error) {
    console.error(error);
    Swal.fire('Error', 'No fue posible eliminar la relación', 'error');
  }
};

$(async function () {
  try {
    const p = await enviarPeticion({ link: LINK_RJD, op: 'permiso' });
    puedeEditarRJD = !!p.editar;
  } catch (e) {
    puedeEditarRJD = false;
  }
  if (!puedeEditarRJD) {
    $('#panel-asignar').hide();
  }
  await cargarRolesRJD();
  listarRelacionesRJD();
  $('#asignar').click(asignarRJD);
  $('#filtro').on('keyup', listarRelacionesRJD);
});
