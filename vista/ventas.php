<!DOCTYPE html>
<html lang="es">
<?php require_once("comunes/encabezado.php"); ?>

<body>
    <?php require_once("comunes/sidebar.php"); ?>
    <div class="d-flex min-vh-100 position-relative bg-light">

        <main class="main-content w-100 p-4">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-3">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-outline-dark d-md-none border-0 p-1"
                        id="btn-toggle-sidebar"
                        data-bs-toggle="collapse"
                        data-bs-target="#sidebarMenu"
                        aria-controls="sidebarMenu"
                        aria-expanded="false"
                        aria-label="Toggle navigation">
                        <i class="bi bi-list" style="font-size: 2rem;"></i>
                    </button>

                    <div>
                        <h2 class="text-dashboard mb-1"><i class="bi bi-receipt"></i> Historial de Ventas</h2>
                        <p class="text-muted mb-0">Revisa y gestiona todas las ventas concretadas de tu negocio.</p>
                    </div>
                </div>

                <div class="d-grid d-md-block">
                    <button type="button" id="incluir" class="btn btn-crear d-flex align-items-center justify-content-center gap-2 shadow-sm py-2 px-3 rounded-3" data-bs-toggle="modal" data-bs-target="#modal_venta">
                        <i class="bi bi-plus-circle fs-5"></i>
                        <span class="d-none d-md-inline">Agregar Nueva Venta</span>
                    </button>
                </div>
            </div>

            <hr class="text-secondary mb-4">

            <div class="row mb-4 g-3">
                <!-- BUSCADOR -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="input-group bg-white border rounded-3 align-items-center shadow-sm h-100">
                        <span class="input-group-text bg-transparent border-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="buscarVenta" name="buscarVenta" class="form-control border-0 py-2 shadow-none" placeholder="Buscar Venta...">
                    </div>
                </div>

                <!-- BUSCADOR POR FECHAS -->
                <div class="col-12 col-md-4 col-lg-3">
                    <div class="input-group bg-white border rounded-3 align-items-center shadow-sm h-100">
                        <input type="date" id="buscarFecha" name="buscarFecha" class="form-control border-0 py-2 shadow-none text-muted">
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                    <h6 class="text-dashboard text-uppercase mb-0" id="fechaAcutal"></h6>
                </div>
                <div class="card-body p-3">
                    <div class="table-responsive">
                        <table id="tblVentas" class="table table-hover align-middle text-center w-100 mb-0">
                            <thead class="text-dashboard border-bottom">
                                <tr>
                                    <th class="text-center py-3">N° Orden</th>
                                    <th class="text-center py-3">Nombre del Personal</th>
                                    <th class="text-center py-3">Monto Total</th>
                                    <th class="text-center py-3">Tipo de Pago</th>
                                    <th class="text-center py-3">Detalles de Venta</th>
                                    <th class="text-center py-3">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- FORMULARIO PARA INGRESAR LA VENTA -->
            <form id="formVentas">
                <input type="hidden" id="accion" name="accion" value="incluir">
                <input type="hidden" id="idVenta" name="idVenta">
                <input type="hidden" id="idDetalle" name="idDetalle">
                <input type="hidden" id="idPedido" name="idPedido">

                <!-- Datos de Venta -->
                <div class="modal fade" id="modal_venta" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 rounded-4 shadow">
                            <div class="modal-header border-0 pb-0">
                                <h5 class="modal-title fw-bold text-dashboard">Formulario de Ventas</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body pt-3">
                                <div class="col mb-3">
                                    <label class="form-label text-muted small fw-bold">Personal</label>
                                    <div class="input-group">
                                        <input type="hidden" id="idpersonal" name="idpersonal">
                                        <input type="text" class="form-control rounded-start-3 border-secondary-subtle" id="personalInfo" placeholder="Seleccione un Personal..." readonly>
                                        <button class="btn btn-primary text-white" type="button" id="listarpersonal" style="background-color: #FF8C00; border-color: #FF8C00;"><i class="bi bi-search"></i> Buscar</button>
                                    </div>
                                </div>

                                <div class="d-grid mt-4">
                                    <button type="button" class="btn btn-crear w-100 mt-3" id="btnSiguienteDetalles">
                                        Procesar Detalles De la Venta <i class="bi bi-arrow-right-square"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Datos del Pedido -->
                <div class="modal fade" id="modal_detallesdepedido" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content border-0 rounded-4 shadow">
                            <div class="modal-header border-0 pb-0">
                                <h5 class="modal-title fw-bold text-dashboard">
                                    <button type="button" class="btn p-0 border-0 bg-transparent text-dashboard me-2 text-decoration-none shadow-none" data-bs-toggle="modal" data-bs-target="#modal_venta" title="Volver al formulario de personal">
                                        <i class="bi bi-arrow-left-circle fs-4 text-orange"></i>
                                    </button>
                                    Formulario de Detalles de Venta
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <h5 class="fw-bold text-dashboard text-center mb-3">Datos del Pedido</h5>

                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <label for="aplicaDelivery" class="form-label text-muted small fw-bold">¿El Pedido es por Tienda o por Delivery?</label>
                                        <select class="form-select rounded-3" id="aplicaDelivery" name="aplicaDelivery" required>
                                            <option value="No">Por Tienda</option>
                                            <option value="Sí">Por Delivery</option>
                                        </select>
                                    </div>
                                </div>

                                <div id="seccionDelivery" style="display: none;">
                                    <div class="row">
                                        <div class="col-md-12 mb-2">
                                            <p class="small mb-2" style="opacity: 0.5;">Dirección de delivery.</p>
                                            <label for="zonaDelivery" class="form-label text-muted small fw-bold">Zona</label>
                                            <select class="form-select rounded-3" id="zonaDelivery" name="zonaDelivery">
                                                <option value="">Seleccione...</option>
                                                <option value="Este">Este</option>
                                                <option value="Oeste">Oeste</option>
                                                <option value="Centro">Centro</option>
                                                <option value="Norte">Norte</option>
                                                <option value="Sur">Sur</option>
                                            </select>
                                            <span id="szonaDelivery" class="text-danger small"></span>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <label for="calleDelivery" class="form-label text-muted small fw-bold">Calle</label>
                                            <input type="text" class="form-control rounded-3" id="calleDelivery" name="calleDelivery">
                                            <span id="scalleDelivery" class="text-danger small"></span>
                                        </div>

                                        <div class="col-md-6 mb-2">
                                            <label for="numCasaDelivery" class="form-label text-muted small fw-bold">Num. Casa</label>
                                            <input type="text" class="form-control rounded-3" id="numCasaDelivery" name="numCasaDelivery">
                                            <span id="snumCasaDelivery" class="text-danger small"></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-4 mt-3">
                                    <div class="col-md-6 mb-2 mb-md-0">
                                        <label class="form-label text-muted small fw-bold">Cliente</label>
                                        <div class="input-group">
                                            <input type="hidden" id="idCliente" name="idCliente">
                                            <input type="text" class="form-control rounded-start-3 border-secondary-subtle" id="clienteInfo" placeholder="Seleccione un cliente..." readonly>
                                            <button class="btn btn-primary text-white" type="button" id="listarcliente" style="background-color: #FF8C00; border-color: #FF8C00;"><i class="bi bi-search"></i> Buscar</button>
                                        </div>
                                    </div>
                                    <div class="col-md-6 d-flex align-items-end">
                                        <button class="btn btn-success w-100 py-2" type="button" id="listarproducto"><i class="bi bi-cart-plus"></i> Añadir Producto</button>
                                    </div>
                                </div>

                                <div class="table-responsive border rounded-3 mb-3 shadow-sm">
                                    <table class="table table-hover mb-0 text-center align-middle">
                                        <thead class="table-light text-dashboard">
                                            <tr>
                                                <th>Código</th>
                                                <th>Producto</th>
                                                <th>Precio</th>
                                                <th>Cantidad</th>
                                                <th>SubTotal</th>
                                                <th>Quitar</th>
                                            </tr>
                                        </thead>
                                        <tbody id="detallesdeventa">
                                        </tbody>
                                    </table>
                                </div>

                                <div class="d-flex justify-content-end mb-3">
                                    <h4 class="text-dashboard fw-bold mb-0">Total: <span id="totalPrecio" class="text-success">$0.00</span></h4>
                                </div>

                                <div class="d-grid mt-4">
                                    <button type="button" class="btn btn-crear py-2 fw-semibold" id="btnSiguientePago">
                                        <i class="bi bi-check-circle"></i> Procesar Detalles del Pago
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Datos Del Pago -->
                <div class="modal fade" id="modal_detallesdepago" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 rounded-4 shadow">
                            <div class="modal-header border-0 pb-0">
                                <h5 class="modal-title fw-bold text-dashboard">
                                    <button type="button" class="btn p-0 border-0 bg-transparent text-dashboard me-2 text-decoration-none shadow-none" data-bs-toggle="modal" data-bs-target="#modal_detallesdepedido" title="Volver al formulario de productos ">
                                        <i class="bi bi-arrow-left-circle fs-4 text-orange"></i>
                                    </button>
                                    Formulario de Datos del Pago
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body pt-3">
                                <h5 class="fw-bold text-dashboard text-center mb-3">Datos del Pago</h5>

                                <div class="mb-3">
                                    <label for="tipoPago" class="form-label text-muted small fw-bold">Tipo de Pago</label>
                                    <select class="form-select rounded-3" id="tipoPago" name="tipoPago" required>
                                        <option value="">Seleccione...</option>
                                        <option value="Efectivo">Efectivo</option>
                                        <option value="Pago Móvil">Pago Móvil</option>
                                        <option value="Tarjeta">Tarjeta</option>
                                    </select>
                                    <small id="stipoPago" class="text-danger fw-semibold"></small>
                                </div>

                                <div id="datosPagoMovil" style="display:none;">
                                    <div class="row">
                                        <div class="mb-3">
                                            <label class="form-label text-muted small fw-bold">Cuenta Bancaria</label>
                                            <div class="input-group">
                                                <input type="hidden" id="idcuenta" name="idCuenta">
                                                <input type="text" class="form-control rounded-start-3 border-secondary-subtle" id="cuentasInfo" placeholder="Seleccione una cuenta..." readonly>
                                                <button class="btn btn-primary text-white" type="button" id="listarcuentas" style="background-color: #FF8C00; border-color: #FF8C00;"><i class="bi bi-search"></i> Buscar</button>
                                            </div>
                                            <small id="scuentas" class="text-danger fw-semibold"></small>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="cedulaPago" class="form-label text-muted small fw-bold">Cédula de quien pagó</label>
                                            <input type="text" class="form-control rounded-3" id="cedulaPago" name="cedulaPago" maxlength="12">
                                            <span id="scedulaPago" class="text-danger small"></span>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="tlfPago" class="form-label text-muted small fw-bold">Teléfono de quien pagó</label>
                                            <input type="text" class="form-control rounded-3" id="tlfPago" name="tlfPago" maxlength="12">
                                            <span id="stlfPago" class="text-danger small"></span>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label for="refPago" class="form-label text-muted small fw-bold">Referencia del pago (Últimos 4 digitos)</label>
                                            <input type="text" class="form-control rounded-3" id="refPago" name="refPago" maxlength="4">
                                            <span id="srefPago" class="text-danger small"></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-grid mt-4">
                                    <button type="button" class="btn btn-crear w-100 mt-3" id="btnFinalizarVenta">
                                        Finalizar Venta <i class="bi bi-check2-all"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <!-- FIN DEL FORMULARIO -->

            <!-- LISTADOS DE SELECCIÓN -->
            <!-- Listado de Personal -->
            <div class="modal fade" id="modal_personal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content rounded-4 shadow">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold text-dashboard">Listado de Personal</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive rounded-3 border">
                                <table class="table table-hover text-center align-middle mb-0">
                                    <thead class="table-light text-dashboard">
                                        <tr>
                                            <th>Cédula</th>
                                            <th>Nombre</th>
                                            <th>Apellido</th>
                                        </tr>
                                    </thead>
                                    <tbody id="listaPersonalModal"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Listado de Clientes -->
            <div class="modal fade" id="modal_clientes" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content rounded-4 shadow">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold text-dashboard">Listado de Clientes</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive rounded-3 border">
                                <table class="table table-hover text-center align-middle mb-0">
                                    <thead class="table-light text-dashboard">
                                        <tr>
                                            <th>Cédula</th>
                                            <th>Nombre y Apellido</th>
                                            <th>Teléfono</th>
                                        </tr>
                                    </thead>
                                    <tbody id="listaClientesModal"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Listado de Productos -->
            <div class="modal fade" id="modal_productos" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content rounded-4 shadow">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold text-dashboard">Catálogo de Productos</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive rounded-3 border">
                                <table class="table table-hover text-center align-middle mb-0">
                                    <thead class="table-light text-dashboard">
                                        <tr>
                                            <th>Código</th>
                                            <th>Producto</th>
                                            <th>Precio</th>
                                        </tr>
                                    </thead>
                                    <tbody id="listaProductosModal"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Listado de Cuentas -->
            <div class="modal fade" id="modal_cuentas" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content rounded-4 shadow">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold text-dashboard">Listado de Cuentas</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive rounded-3 border">
                                <table class="table table-hover text-center align-middle mb-0">
                                    <thead class="table-light text-dashboard">
                                        <tr>
                                            <th>Banco</th>
                                            <th>Numero de Cuenta</th>
                                            <th>Cedula Del Titular</th>
                                            <th>Telefono Del Titular</th>
                                            <th>Tipo de Cuenta</th>
                                        </tr>
                                    </thead>
                                    <tbody id="listaCuentasModal"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- FIN DE LAS LISTAS -->

            <!-- Modal Ver Detalle -->
            <div class="modal fade" id="modal_ver_detalle" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 rounded-4 shadow p-3">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold text-dashboard"><i class="bi bi-receipt"></i> Detalle de la Venta</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body" id="contenidoDetalleVenta">
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Llamada del archivo JavaScript -->
    <script src="js/ventas.js"></script>
    <script src="js/datatables.js"></script>
    <script src="js/sweetalert.js"></script>
</body>

</html>