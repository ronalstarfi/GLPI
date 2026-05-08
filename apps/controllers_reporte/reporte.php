<?php
session_start();
if (empty($_SESSION['id'])) {
  header('location: /../fondas/views/auth/login.php');
  exit();
}
require_once('../../config/conexion.php');

$id_recibo = intval($_POST['id_recibo'] ?? 0);
if ($id_recibo <= 0) {
  echo "ID de recibo inválido.";
  exit;
}

ob_start();

// Obtener datos del recibo y datos del usuario desde la tabla usuarios usando prepared statement
$stmt = $conexion->prepare("
    SELECT r.*, CONCAT(u.nombre, ' ', u.apellido) AS nombre_empleado, u.cedula
    FROM recibo_pago r
    LEFT JOIN usuarios u ON r.id_usuario = u.id
    WHERE r.id_recibo = ?
    LIMIT 1
");
$stmt->bind_param("i", $id_recibo);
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
      margin-top: 20px;
    }

    table,
    th,
    td {
      border: 1px solid #ddd;
    }

    th,
    td {
      color: #333;

      padding: 10px;
      text-align: left;
    }

    th {
      background-color: #f4f4f4;
    }

    tr:nth-child(even) {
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
      overflow: auto;
    }

    .company {
      float: left;
      font-size: 18px;
      font-weight: 700;
    }

    .company small {
      display: block;
      font-weight: 400;
      font-size: 11px;
      color: #666;
      margin-top: 4px;
    }

    .recibo-info {
      float: right;
      text-align: right;
      font-size: 12px;
      line-height: 1.5;
    }

    .recibo-info .title {
      font-weight: 700;
      font-size: 15px;
      margin-bottom: 4px;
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

    table.items thead th {
      text-align: left;
      padding: 7px 6px;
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
      width: 100%;
      border-collapse: collapse;
      margin-top: 12px;
    }

    .period-cell {
      vertical-align: top;
      width: 50%;
      padding: 0 8px;
      box-sizing: border-box;
    }

    .period-title {
      display: block;
      font-weight: 700;
      margin-bottom: 8px;
      font-size: 13px;
    }

    /* Mantener estilos de las tablas internas */
    .period-items {
      width: 100%;
      border-collapse: collapse;
      margin-top: 6px;
    }

    .period-items thead th {
      background: #f7f7f7;
      padding: 6px;
      font-weight: 700;
      text-align: left;
    }

    .period-items td {
      padding: 6px;
      border-bottom: 1px solid #eee;
      vertical-align: top;
    }

    .text-right {
      text-align: right;
    }

    /* === Columnas laterales === */
    .columns {
      margin-top: 12px;
      overflow: auto;
    }

    .col {
      float: left;
      width: 48%;
      margin-right: 4%;
      padding: 8px 10px;
      background: #fcfcfc;
      box-sizing: border-box;
      border-radius: 4px;
    }

    .col:last-child {
      margin-right: 0;
    }

    .col strong {
      font-size: 13px;
      border-bottom: 1px solid #ccc;
      display: block;
      padding-bottom: 4px;
    }

    /* === Totales === */
    .totals {
      margin-top: 0px;
      text-align: right;
    }

    .totals .box {
      display: inline-block;

      padding-top: 8px;
      font-size: 13px;
    }

    .totals .box div {
      display: flex;
      justify-content: space-between;
      padding: 4px 0;
    }

    .totals .box div:last-child {
      font-size: 15px;
      font-weight: 700;
      padding-top: 8px;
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
        FONDAS<br>
        <small>G-20008280-1</small>
      </div>
      <div class="recibo-info">
        <div class="title">RECIBO DE PAGO</div>
        <div>Recibo #: <?= htmlspecialchars($row['id_recibo']) ?></div>
      </div>
    </div>
    <br>
    <table>
      <thead>
        <tr>
          <td> <strong>Nro.</strong></td>
          <td><strong>Apellidos y Nombre</strong></td>
          <td style="text-align:right"><strong>Cédula</strong></td>
          <td><strong>Direccion y Oficina de Adscripcion</strong></td>
          <td><strong>Fecha Pago</strong></td>

        </tr>
      </thead>
      <tbody>
        <tr>
          <td><?= htmlspecialchars($row['id_recibo']) ?></td>
          <td><?= htmlspecialchars($empleado) ?></td>
          <td style="text-align:right"><?= htmlspecialchars($row['cedula'] ?? 'N/A') ?></td>
          <td><?= htmlspecialchars($row['departamento'] ?? 'N/A') ?></td>
          <td> <?= htmlspecialchars($fecha_emision) ?></td>

      </tbody>
    </table>

    <!-- Reemplazo: tabla contenedora con dos celdas para las quincenas -->
    <table class="periods-table" role="presentation" aria-label="Periodos">
      <tr>
        <td class="period-cell">
          <span class="period-title">Primera Quincena</span>
          <table class="period-items" role="presentation">
            <thead>
              <tr>
                <th>Concepto</th>
                <th class="text-right">Ingresos</th>
                <th class="text-right">Deducciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($ingresos as $it): ?>
                <tr>
                  <td><?= htmlspecialchars($it['label']) ?></td>
                  <td class="text-right"><?= number_format($it['value'], 2, ',', '.') ?></td>
                  <td class="text-right"></td>
                </tr>
              <?php endforeach; ?>

              <?php foreach ($deducciones as $d): ?>
                <tr>
                  <td><?= htmlspecialchars($d['label']) ?></td>
                  <td class="text-right"></td>
                  <td class="text-right">- <?= number_format($d['value'], 2, ',', '.') ?></td>
                </tr>
              <?php endforeach; ?>

              <tr>
                <td><strong>Total Ingresos</strong></td>
                <td class="text-right"><strong><?= number_format($total_ingresos, 2, ',', '.') ?></strong></td>
                <td class="text-right"><strong>- <?= number_format($total_deducciones, 2, ',', '.') ?></strong></td>
              </tr>
            </tbody>
          </table>
        </td>

        <td class="period-cell">
          <span class="period-title">Segunda Quincena</span>
          <table class="period-items" role="presentation">
            <thead>
              <tr>
                <th>Concepto</th>
                <th class="text-right">Ingresos</th>
                <th class="text-right">Deducciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($ingresos as $it): ?>
                <tr>
                  <td><?= htmlspecialchars($it['label']) ?></td>
                  <td class="text-right"><?= number_format($it['value'], 2, ',', '.') ?></td>
                  <td class="text-right"></td>
                </tr>
              <?php endforeach; ?>

              <?php foreach ($deducciones as $d): ?>
                <tr>
                  <td><?= htmlspecialchars($d['label']) ?></td>
                  <td class="text-right"></td>
                  <td class="text-right">- <?= number_format($d['value'], 2, ',', '.') ?></td>
                </tr>
              <?php endforeach; ?>

              <tr>
                <td><strong>Total Ingresos</strong></td>
                <td class="text-right"><strong><?= number_format($total_ingresos, 2, ',', '.') ?></strong></td>
                <td class="text-right"><strong>- <?= number_format($total_deducciones, 2, ',', '.') ?></strong></td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
    </table>

    <div class="totals">
      <div class="box">
        <table>
          <thead>
            <tr>
              <td></td>
              <td><strong>Asignaciones</strong></td>
              <td style="text-align:right"><strong>Deducciones</strong></td>
              <td><strong>Abonado</strong></td>

            </tr>
          </thead>
          <tbody>
            <tr>
              <td>NETO A PAGAR EN EL MES Bs</td>
              <td><?= number_format($mensual_ingresos, 2, ',', '.') ?></td>
              <td style="text-align:right"> <?= number_format($mensual_deducciones, 2, ',', '.') ?></td>
              <td><?= number_format($neto, 2, ',', '.') ?></td>

          </tbody>
        </table>
      </div>
    </div>


    <div class="signature">
      <div>
        <div style="height:60px; border-bottom:1px solid #ddd; width:250px;"></div>
        <div style="text-align:center; margin-top:6px;">Firma Empleado</div>
      </div>
      <div>
        <div style="height:60px; border-bottom:1px solid #ddd; width:250px;"></div>
        <div style="text-align:center; margin-top:6px;">Firma Responsable</div>
      </div>
    </div>
    <br><br><br><br>

    <div class="note">
      Este documento es generado electrónicamente y sirve como comprobante de pago.
    </div>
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