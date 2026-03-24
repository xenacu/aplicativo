<!DOCTYPE html>
<html>
<head>
    <title>Orden de Trabajo</title>
    <style>
        /* Ajustes para A5 */
        @page { margin: 1cm; }
        body { font-family: Arial, sans-serif; font-size: 10px; line-height: 1.2; }

        .header { text-align: center; margin-bottom: 15px; }
        .header h3 { font-size: 12px; margin: 2px 0; }
        .header h4 { font-size: 11px; margin: 2px 0; font-weight: normal; }
        .header p { font-size: 9px; margin: 0; font-style: italic; }
        .header h2 { font-size: 14px; margin-top: 10px; text-decoration: underline; }

        .box { border: 1px solid #000; padding: 5px; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 3px; vertical-align: top; }
        .label { font-weight: bold; }

        /* Cuadraditos de Checkbox */
        .check-box {
            display: inline-block; width: 10px; height: 10px; border: 1px solid #000;
            margin-left: 3px; text-align: center; line-height: 10px; font-size: 8px;
        }

        .signatures { margin-top: 40px; width: 100%; text-align: center; }
        .sig-line { border-top: 1px solid #000; width: 80%; display: inline-block; padding-top: 3px; font-size: 9px; }
    </style>
</head>
<body>

<div class="header">
    <h3>UNIVERSIDAD NACIONAL DE EDUCACIÓN</h3>
    <h4>Enrique Guzmán y Valle</h4>
    <p>“Alma Máter del Magisterio Nacional”</p>
    <br>
    <h3>OFICINA DE TECNOLOGÍAS DE LA INFORMACIÓN</h3>
    <h4>Unidad de Soporte Técnico y Redes</h4>
    <h2>ORDEN DE TRABAJO N° {{ str_pad($incident->id, 4, '0', STR_PAD_LEFT) }}–{{ date('Y') }}-USTyR-OTI</h2>
</div>

<div class="box">
    <table>
        <tr>
            <td width="15%"><span class="label">TÉCNICO:</span></td>
            <td width="35%">{{ strtoupper($incident->technician->name) }}</td>
            <td width="15%"><span class="label">FECHA:</span></td>
            <td width="35%">{{ \Carbon\Carbon::parse($incident->incident_date)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td><span class="label">DEPENDENCIA:</span></td>
            <td>{{ strtoupper($incident->dependency) }}</td>
            <td><span class="label">USUARIO:</span></td>
            <td>{{ strtoupper($incident->reported_by) }}</td>
        </tr>
    </table>
</div>

<div class="box">
    <span class="label">EQUIPO:</span>
    <table style="width: 100%; margin-top: 5px;">
        <tr>
            <td>CPU <div class="check-box">{{ $incident->equipment_type == 'CPU' ? 'X' : '' }}</div></td>
            <td>MONITOR <div class="check-box">{{ $incident->equipment_type == 'MONITOR' ? 'X' : '' }}</div></td>
            <td>PROYECTOR <div class="check-box">{{ $incident->equipment_type == 'PROYECTOR' ? 'X' : '' }}</div></td>
        </tr>
        <tr>
            <td>TECLADO <div class="check-box">{{ $incident->equipment_type == 'TECLADO' ? 'X' : '' }}</div></td>
            <td>IMPRESORA <div class="check-box">{{ $incident->equipment_type == 'IMPRESORA' ? 'X' : '' }}</div></td>
            <td>SCANNER <div class="check-box">{{ $incident->equipment_type == 'SCANNER' ? 'X' : '' }}</div></td>
        </tr>
        <tr>
            <td colspan="2">MULTIFUNCIONAL <div class="check-box">{{ $incident->equipment_type == 'MULTIFUNCIONAL' ? 'X' : '' }}</div></td>
            <td>OTRO <div class="check-box">{{ $incident->equipment_type == 'OTRO' ? 'X' : '' }}</div></td>
        </tr>
    </table>

    <div style="margin-top: 8px; border-top: 1px dotted #ccc; padding-top: 5px;">
        <span class="label">COD. INVE:</span> {{ $incident->inventory_code ?? '___________' }} &nbsp;
        <span class="label">SBN:</span> {{ $incident->sbn_code ?? '___________' }} &nbsp;
        <span class="label">N/S:</span> {{ $incident->serial_number ?? '___________' }}
    </div>
</div>

<div class="box">
    <span class="label">ACTIVIDAD:</span>
    <div style="margin-top: 2px;">{{ $incident->activity }}</div>

    <br>
    <span class="label">SERVICIO REALIZADO:</span>
    <div style="height: 100px; border: 1px dashed #ccc; padding: 5px; margin-top: 2px;">
        {{ $incident->service_performed }}
    </div>
</div>

<div style="margin-top: 10px; font-size: 9px;">
    <span class="label">CONFORMIDAD DE SERVICIO:</span>
</div>

<table class="signatures">
    <tr>
        <td width="50%"><div class="sig-line">FIRMA DEL TÉCNICO</div></td>
        <td width="50%"><div class="sig-line">FIRMA DE LA DEPENDENCIA</div></td>
    </tr>
</table>

</body>
</html>
