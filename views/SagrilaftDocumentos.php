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
        <table class="form" width="100%">
          <thead>
            <tr>
              <th colspan="2">DOCUMENTOS RELACIONADOS CON SAGRILAFT</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Tipo de documento</td>
              <td><select class="form-control" id="slcTipoDoc">
                  <option value="1">1.Manual SAGRILAFT</option>
                  <option value="2">2.Programa de ética empresarial</option>
                  <option value="3">3.Matriz de riesgo</option>
                  <option value="4">4.Actas de reunión gerencial</option>
                  <option value="5">5.Resultados de auditorias</option>
                  <option value="6">6.Informes enviados a las entidades de control</option>
                  <option value="7">7.Hoja de vida del oficial de cumplimiento </option>
                </select></td>
            </tr>
            <tr>
              <td>Selección de documento</td>
              <td><input type="file" class="form-control class-limpiar-form" id="file1" accept=".pdf"></td>
            </tr>
            <tr>
              <td>Notas</td>
              <td><textarea class="notas class-limpiar-form" id="txtNotas"></textarea></td>
            </tr>
            <tr>
              <td colspan="2"><button type="button" class="btn btn-default" aria-label="Left Align" id="btn-guardar"> <span class="glyphicon glyphicon-floppy-disk" aria-hidden="true"></span> Guardar </button>
                <button type="button" class="btn btn-default" aria-label="Left Align" id="btn-limpiar"> <span class="glyphicon glyphicon-file" aria-hidden="true"></span> Limpiar</button></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="tab-pane fade in" id="dvListar">
        <table class="form" width="100%">
          <tbody>
            <tr>
              <td><input type="text" placeholder="Filtro de búsqueda" size="40" class="form-control" id="filtro" name="filtro" autocomplete="off"></td>
              <td><button type="button" class="btn btn-default" aria-label="Left Align" id="btn-consultar"> <span class="glyphicon glyphicon-send" aria-hidden="true"></span> Consultar</button></td>
            </tr>
          </tbody>
        </table>
        <div id="result"></div>
      </div>
    </div>
  </div>
</div>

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
<script type="text/javascript" src="../controllers/SagrilaftDocumentos.js?<?php  echo(rand()); ?>"></script> 