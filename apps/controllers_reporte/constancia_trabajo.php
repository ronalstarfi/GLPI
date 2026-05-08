<?php
session_start();
if (empty($_SESSION['id'])) {
  header('location: /../fondas/views/auth/login.php');
  exit();
}
require_once('../../config/conexion.php');

$id_usuario = $_POST['id_usuario'] ?? null;
if (!$id_usuario) {
  echo "ID de usuario no proporcionado.";
  exit;
}

ob_start();

$signature_data = [
  'qr_code_image' => 'qr_code_generated.png', // Ruta a la imagen del QR
  'stamp_image' => 'stamp_official.png',     // Ruta a la imagen del sello
  'manager_name' => 'MARIA ALEXANDRA FIGUERDA',
  'manager_role' => 'GERENTE DE GESTIÓN HUMANA',
  'providencia_admin' => '001/2011',
  'providencia_date' => '04/01/2011',
  'gaceta_num' => '39.588',
  'gaceta_date' => '06/01/2011'
];

// Obtener datos del recibo y datos del usuario desde la tabla usuarios usando prepared statement
$stmt = $conexion->prepare("
    SELECT r.*, CONCAT(u.nombre, ' ', u.apellido) AS nombre_empleado, u.cedula , u.cargo, u.dependencia , u.direccion
    FROM recibo_pago r
    LEFT JOIN usuarios u ON r.id_usuario = u.id
    WHERE r.id_usuario = ?
    LIMIT 1
");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows == 0) {
  echo "Recibo no encontrado.";
  exit;
}

$row = $result->fetch_assoc();
$stmt->close();


// Mapea ingresos y deducciones a etiquetas para mostrar en el recibo
$ingresos = [
  ['label' => 'Sueldo / Cargo',      'value' => floatval($row['sueldo_cargo']   ?? 0)],
  ['label' => 'Prima antigüedad',    'value' => floatval($row['prima_antiguedad'] ?? 0)],
  ['label' => 'Prima hijo',          'value' => floatval($row['prima_hijo']     ?? 0)],
  ['label' => 'Prima Profesionalizacion',          'value' => floatval($row['prima_profesionalizacion']     ?? 0)],
];

// Deducciones explícitas: seguro social, fondo_ahorro_vivienda, fondo_jubilacion
$deducciones = [
  ['label' => 'Seguro social',               'value' => floatval($row['seguro_social']               ?? 0)],
  ['label' => 'Fondo ahorro vivienda',       'value' => floatval($row['fondo_ahorro_vivienda']      ?? 0)],
  ['label' => 'Fondo jubilación',            'value' => floatval($row['fondo_jubilacion']           ?? 0)],
  ['label' => 'Regimen Prestacional',            'value' => floatval($row['regimen_prestacional']           ?? 0)],
];

$total_ingresos = 0;
foreach ($ingresos as $it) $total_ingresos += $it['value'];

$total_deducciones = 0;
foreach ($deducciones as $d) $total_deducciones += $d['value'];

// Totales mensuales sumando ambas quincenas
$mensual_ingresos = $total_ingresos * 2;
$mensual_deducciones = $total_deducciones * 2;

$neto = $mensual_ingresos - $mensual_deducciones;

$fecha_emision = $row['fecha_emision'] ?? date('Y-m-d');
$empleado = $row['nombre_empleado'] ?? ("Empleado #" . ($row['id_usuario'] ?? 'N/A'));
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Recibo de Pago #<?= htmlspecialchars($row['id_recibo']) ?></title>
  <style>
    /* === Configuración general de impresión === */
    @page {
      size: letter;
      /* Tamaño carta: 8.5 x 11 pulgadas */
      margin: 20mm 18mm 20mm 18mm;
      /* Márgenes equilibrados */
    }

    body {
      font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
      color: #222;
      margin: 0;
      padding: 0;
      background: #fff;
      font-size: 12.5px;
      /* Tamaño de texto óptimo para carta */
      line-height: 1.4;
    }

    /* === Contenedor principal === */
    .receipt {
      width: 100%;
      max-width: 100%;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: -22px;
    }

    table,
    th,
    td {
      border: 1px solid #ddd;
    }

    th,
    td {
      color: #333;
      padding: 6px 8px;
      /* reducir padding general */
      text-align: left;
      line-height: 1.15;
      /* compacto */
      vertical-align: middle;
    }

    th {
      background-color: #f4f4f4;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    /* Estilo base para la tabla específica */
    .tabla-info-empleado {
      width: 100%;
      border-collapse: collapse;
      margin-top: -22px;
      margin-bottom: -55px;
      table-layout: fixed;
      /* Asegura columnas de ancho simétrico */
    }

    /* Estilo para todas las celdas (encabezados y datos) */
    .tabla-info-empleado th,
    .tabla-info-empleado td {
      border: 1px solid #ddd;
      padding: 4px 6px;
      /* filas del tbody más juntas */
      text-align: left;
      color: #333;
      overflow-wrap: break-word;
      line-height: 1.12;
      font-size: 12px;
    }

    /* Estilo solo para las celdas de encabezado (th) */
    .tabla-info-empleado th {
      padding: 1px;
      background-color: #f4f4f4;
    }

    /* Estilo de "cebra" para las filas pares del cuerpo (tbody) */
    .tabla-info-empleado tbody tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    .form-group {
      margin-bottom: 15px;
    }

    label {
      display: block;
      margin-bottom: 5px;
    }

    /* === Encabezado === */
    .header {
      padding-bottom: 10px;
      margin-bottom: 34px;
      position: relative;
      /* necesario para centrar absolutamente el bloque */
    }

    .img-logo img {
      margin-top: 10px;
      width: 200px;
    }

    .company {
      position: absolute;
      transform: translateX(-50%);
      text-align: center;
      left: 50%;
      font-size: 11px;
      font-weight: 700;
      margin: 0;
      width: 100%;
      height: 100%;
    }

    .company2 {
      position: absolute;
      transform: translateX(-50%);
      text-align: center;
      left: 50%;
      top: 250px;
      font-size: 11px;
      font-weight: 700;
      margin: 0;
      width: 100%;
      height: 100%;
    }


    .company3 {
      position: absolute;
      transform: translateX(-50%);
      text-align: left;
      left: 50%;
      font-size: 11px;
      font-weight: 650;
      margin: 0;
      width: 100%;
      margin-top: -10px;
      height: 100%;
    }

    .recibo-info {
      background-color: #e23d71ff;
      position: absolute;
      left: 50%;
      top: 100px;
      /* ajusta este valor según necesites */
      transform: translateX(-50%);
      text-align: center;
      font-size: 9px;
      line-height: 1.5;
      width: 100%;
    }

    .recibo-info .title {
      font-weight: 700;
      font-size: 10px;
      margin: 0;
      padding: 0;
      text-align: center;
      display: block;
    }

    /* === Información del empleado === */
    .meta {
      margin: 10px 0 16px;
      overflow: auto;
    }

    .meta>div {
      width: 48%;
      box-sizing: border-box;
      display: inline-block;
      font-size: 12.5px;
    }

    .signature-section {
      /* Reemplazamos flex por display:table para compatibilidad y control en dompdf */
      margin-top: -30px;
      width: 100%;
      border: 1px solid #ccc;
      padding: 10px;
      font-family: Arial, sans-serif;
      font-size: 12px;
      box-sizing: border-box;
      display: table;
      table-layout: fixed;
      background: transparent;
    }

    .signature-left,
    .signature-right {
      display: table-cell;
      vertical-align: top;
      padding: 6px;
      box-sizing: border-box;
    }

    .signature-left {
      width: 40%;
      /* Centrar contenido de la columna izquierda */
      text-align: center;
    }

    .signature-right {
      width: 60%;
      padding-left: 12px;
      text-align: left;
    }

    .signature-box {
      text-align: center;
      border-bottom: 1px solid #ccc;
      padding-bottom: 6px;
      margin-bottom: 8px;
      width: 100%;
    }

    .signature-title {
      font-weight: bold;
      margin: 0 0 6px 0;
      font-size: 12px;
    }

    .qr-code {
      display: inline-block;
      width: 70px;
      height: 70px;
      border: 1px solid #ccc;
      overflow: hidden;
      vertical-align: middle;
      margin: 0 auto;
    }

    .qr-code img {
      max-width: 100%;
      max-height: 100%;
      display: block;
    }

    .stamp-box {
      margin-top: 6px;
      text-align: center;
    }

    .stamp-box img {
      max-width: 120px;
      height: auto;
      display: inline-block;
    }

    .manager-info {
      margin-top: 4px;
    }

    .manager-name {
      font-weight: bold;
      margin: 0 0 4px 0;
      font-size: 12px;
    }

    .manager-role {
      font-size: 11px;
      color: #555;
      margin: 0 0 6px 0;
    }

    .legal-info {
      font-size: 10px;
      line-height: 1.3;
      margin-top: 8px;
    }

    .meta strong {
      display: block;
      font-weight: 700;
      margin-bottom: 3px;
    }

    /* === Tablas de datos === */
    table.items {
      width: 100%;
      border-collapse: collapse;
      margin-top: 6px;
    }

    .const-separator {
      border: none;
      border-top: 18px solid #e23d71ff;
      /* Cambia el grosor aquí */
      margin: 60px auto;
      width: 100%;
      background: #e23d71ff;
    }

    table.items thead th {
      text-align: left;
      padding: 3px 6px;
      border-bottom: 1px solid #bbb;
      font-size: 12.5px;
      background: #f7f7f7;
    }

    table.items tbody td {
      padding: 6px 6px;
      border-bottom: 1px solid #eee;
      vertical-align: top;
    }

    /* Reemplazo: usar tabla para columnas (más estable en dompdf) */
    .periods-table {
      width: 50%;
      margin: -55px auto;
      /* centra la tabla */
      text-align: center;
      border: none;
      background: transparent;
    }

    .period-cell {
      vertical-align: top;
      width: 50%;
      padding: 0 8px;
      box-sizing: border-box;
      border: none;
      background: transparent;
    }

    .period-title {
      display: block;
      font-weight: 700;
      margin-bottom: 8px;
      font-size: 13px;
    }

    /* Mantener estilos de las tablas internas pero sin bordes */
    .period-items {
      font-size: 7px;
      font-weight: 700;
      width: 100%;
      border-collapse: collapse;
      margin-top: 0px;
      border: none;
      background: transparent;
    }

    .period-items thead th {
      background: transparent;
      padding: 6px;
      font-weight: 700;
      text-align: left;
      border: none;
    }

    .period-items td {
      padding: 3px 6px;
      /* compacta filas dentro de period-items */
      border: none;
      vertical-align: top;
      background: transparent;
      font-size: 11px;
      /* legible pero más compacto */
      line-height: 1.08;
      overflow: hidden;
      white-space: nowrap;
      text-overflow: ellipsis;
    }

    /* Evitar "cebra" u otros fondos */
    .period-items tbody tr:nth-child(even),
    .period-items tbody tr:nth-child(odd) {
      background: transparent;
    }



    /* === Firmas === */
    .signature {
      margin-top: 0px;
      overflow: auto;
    }

    .signature>div {
      float: left;
      width: 45%;
      text-align: center;
    }

    .signature>div:last-child {
      float: right;
    }

    .signature div div:first-child {
      height: 60px;
      border-bottom: 1px solid #aaa;
      margin: 0 auto;
      width: 80%;
    }

    .signature div div:last-child {
      margin-top: 6px;
      font-size: 12px;
    }

    /* === Nota final === */
    .note {
      margin-top: 20px;
      font-size: 11px;
      color: #555;
      text-align: center;
      border-top: 1px dashed #ccc;
      padding-top: 8px;
    }
  </style>

</head>

<body>
  <div class="receipt">
    <div class="header">
      <div class="company">
        FONDO PARA EL DESARROLLO AGRARIO SOCIALISTA OFICINA DE GESTION HUMANA G-20008280-1
      </div>

      <div class="img-logo">
        <img src="http://<?php echo $_SERVER['HTTP_HOST']; ?>/fondas/assets/img/logosinfondo.png" alt="">
      </div>
      <div class="recibo-info">
        <div class="title">CONSTANCIA DE TRABAJO</div>
      </div>
    </div>
    <div class="company3">
      Quien suscribe, Gerente de Gestión Humana del Fondo para el Desarrollo Agrario Socialista(FONDAS),
      hace constar mediante el presente documento y a petición de la parte interesada, la exactitud
      de la información del siguiente paquete mensual para el año 2024, que a continuación se detalla:
    </div>

    <br>
    <div class="const-separator"></div>
    <div class="company2">
      DATOS DEL TRABAJADOR
    </div>
    <table class="tabla-info-empleado">
      <thead>
        <tr>
          <th><strong>Apellidos y Nombre</strong></th>
          <th style="text-align:right"><strong>Cédula</strong></th>
          <th><strong>Fecha Pago</strong></th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td><?= htmlspecialchars($empleado) ?></td>
          <td style="text-align:right"><?= htmlspecialchars($row['cedula'] ?? 'N/A') ?></td>
          <td> <?= htmlspecialchars($fecha_emision) ?></td>
        </tr>
      </tbody>
      <thead>
        <tr>
          <th colspan="2"><strong>DEPENDENCIA DE ADSCRIPCION</strong></th>
          <th><strong>UBICACIÓN</strong></th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td colspan="2"><?= htmlspecialchars($row['dependencia'] ?? 'N/A') ?></td>
          <td><?= htmlspecialchars($row['direccion'] ?? 'N/A') ?></td>
        </tr>
      </tbody>
      <thead>
        <tr>
          <th colspan="2"><strong>CARGO</strong></th>
          <th><strong>SALARIO MENSUAL</strong></th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td colspan="2"><?= htmlspecialchars($row['cargo'] ?? 'N/A') ?></td>
          <td><?= number_format($mensual_ingresos, 2, ',', '.') ?></td>
        </tr>
      </tbody>
    </table>
    <div class="const-separator"></div>
    <!-- Reemplazo: tabla contenedora con dos celdas para las quincenas -->
    <table class="periods-table" role="presentation" aria-label="Periodos">
      <tr>
        <td class="period-cell">
          <span class="period-title">DESGLOCE DE CONCEPTOS</span>
          <table class="period-items" role="presentation">
            <tbody>
              <?php foreach ($ingresos as $it): ?>
                <tr>
                  <td><?= htmlspecialchars($it['label']) ?></td>
                  <td class="text-right"><?= number_format($it['value'], 2, ',', '.') ?></td>
                </tr>
              <?php endforeach; ?>
              <tr>
                <td><strong>Total Ingresos</strong></td>
                <td class="text-right"><strong><?= number_format($total_ingresos, 2, ',', '.') ?></strong></td>
              </tr>
            </tbody>
          </table>
        </td>

      </tr>
    </table>
    <div class="const-separator"></div>
    <div class="company3" style="margin-top: -50px;">
      OBSERVACIONES:

      Fundamentado en los establecido en la Ley de Alimentación para los Trabajadores en su Articulo 5,
      Parágrafo 1° de mayo de 2023 dicho monto sera pagado, y sujeto a cambios en los proximos meses
      (Bs. 1925,00 Beneficio).
      <small>Número Patronal del Instituto Venezolano del Seguro Social IVSS N°19865298</small>
    </div>
    <div class="const-separator" style="position:relative; margin-top: -0px; top:10px;"></div>


    <div class="signature-section">
      <div class="signature-left">
        <div class="signature-box">
          <p class="signature-title">FIRMAR Y SELLO</p>
          <div class="qr-code">
            <img src="<?php echo htmlspecialchars($signature_data['qr_code_image']); ?>" alt="Código QR">
          </div>
        </div>

        <div class="stamp-box">
          <img src="<?php echo htmlspecialchars($signature_data['stamp_image']); ?>" alt="Sello de la institución">
        </div>
      </div>

      <div class="signature-right">
        <div class="manager-info">
          <p class="manager-name"><?php echo htmlspecialchars($signature_data['manager_name']); ?></p>
          <p class="manager-role"><?php echo htmlspecialchars($signature_data['manager_role']); ?></p>
        </div>

        <div class="legal-info">
          <p style="margin:0">Providencia Administrativa N° <?php echo htmlspecialchars($signature_data['providencia_admin']); ?> de fecha <?php echo htmlspecialchars($signature_data['providencia_date']); ?>.</p>
          <p style="margin:0">Publicada en Gaceta Oficial N° <?php echo htmlspecialchars($signature_data['gaceta_num']); ?> de fecha <?php echo htmlspecialchars($signature_data['gaceta_date']); ?>.</p>
        </div>
      </div>
    </div>
    <br>
  </div>
</body>

</html>
<?php
$html = ob_get_clean();
require_once  '../../dompdf/autoload.inc.php';

use Dompdf\Dompdf;

$dompdf = new Dompdf();

$options = $dompdf->getOptions();
$options->set(array('isRemoteEnabled' => true));
$dompdf->setOptions($options);

$dompdf->loadHtml($html);

// Ajusta tamaño si prefieres A4
$dompdf->setPaper('letter', 'portrait');
$dompdf->render();
$dompdf->stream("recibo_{$row['id_recibo']}.pdf", array("Attachment" => false));
?>
