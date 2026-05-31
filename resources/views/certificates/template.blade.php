<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificado - {{ $certificate->codigo }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            background: #fff;
            color: #333;
            line-height: 1.6;
        }
        .certificate {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
            border: 3px solid #1a365d;
            position: relative;
        }
        .certificate::before {
            content: '';
            position: absolute;
            top: 10px;
            left: 10px;
            right: 10px;
            bottom: 10px;
            border: 1px solid #1a365d;
            pointer-events: none;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #1a365d;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            font-size: 28px;
            color: #1a365d;
            text-transform: uppercase;
            letter-spacing: 3px;
        }
        .header h2 {
            font-size: 18px;
            color: #4a5568;
            font-weight: normal;
            margin-top: 5px;
        }
        .body {
            text-align: center;
            padding: 30px 0;
        }
        .body p {
            font-size: 14px;
            margin: 10px 0;
        }
        .body .present {
            font-size: 16px;
            margin: 20px 0;
        }
        .body .name {
            font-size: 24px;
            font-weight: bold;
            color: #1a365d;
            text-transform: uppercase;
            border-bottom: 2px solid #1a365d;
            display: inline-block;
            padding: 0 20px 5px;
            margin: 15px 0;
        }
        .body .achievement {
            font-size: 14px;
            margin: 20px 0;
        }
        .body .course {
            font-size: 18px;
            font-weight: bold;
            color: #2d3748;
        }
        .body .details {
            font-size: 12px;
            color: #718096;
            margin-top: 30px;
        }
        .footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 50px;
            padding-top: 30px;
            border-top: 1px solid #e2e8f0;
        }
        .footer .signature {
            text-align: center;
            min-width: 200px;
        }
        .footer .signature-line {
            border-top: 1px solid #333;
            margin-top: 50px;
            padding-top: 5px;
        }
        .footer .qr {
            text-align: center;
        }
        .footer .qr img {
            width: 80px;
            height: 80px;
        }
        .footer .qr p {
            font-size: 10px;
            color: #718096;
            margin-top: 5px;
        }
        .type-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #1a365d;
            color: white;
            padding: 5px 15px;
            font-size: 12px;
            text-transform: uppercase;
        }
        .grade {
            font-size: 16px;
            font-weight: bold;
            color: #2b6cb0;
            margin: 10px 0;
        }
        @page {
            margin: 20mm;
        }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="type-badge">{{ str_replace('_', ' ', $certificate->tipo->value) }}</div>

        <div class="header">
            <h1>Instituto de Estética</h1>
            <h2>Certificado de {{ $certificate->tipo->value === 'participacion' ? 'Participación' : ($certificate->tipo->value === 'aprobacion' ? 'Aprobación' : 'Excelencia') }}</h2>
        </div>

        <div class="body">
            <p>Este certificado se otorga a:</p>
            <div class="name">{{ $student->nombres }} {{ $student->apellidos }}</div>

            <p class="achievement">Por haber {{ $certificate->tipo->value === 'participacion' ? 'participado' : ($certificate->tipo->value === 'aprobacion' ? 'aprobado satisfactoriamente' : 'destacado por su desempeño excepcional en') }}</p>

            <p class="course">{{ $course->nombre }}</p>

            @if($averageGrade !== null)
                <p class="grade">Promedio Final: {{ number_format($averageGrade, 2) }}/20</p>
            @endif

            <div class="details">
                <p>Código: <strong>{{ $certificate->codigo }}</strong></p>
                <p>Fecha de Emisión: {{ $certificate->fecha_emision->format('d/m/Y') }}</p>
                @if($certificate->fecha_vencimiento)
                    <p>Válido hasta: {{ $certificate->fecha_vencimiento->format('d/m/Y') }}</p>
                @endif
                <p>Docente: {{ $teacher->nombres }} {{ $teacher->apellidos }}</p>
                <p>Grupo: {{ $group->codigo }} | Horario: {{ $group->horario }}</p>
            </div>

            @if($certificate->notas)
                <p style="margin-top: 20px; font-style: italic; color: #4a5568;">
                    "{{ $certificate->notas }}"
                </p>
            @endif
        </div>

        <div class="footer">
            <div class="signature">
                <div class="signature-line">Director Académico</div>
            </div>

            <div class="qr">
                @if($qrCode)
                    <img src="{{ $qrCode }}" alt="QR Code" width="80" height="80" />
                @else
                    <div class="w-20 h-20 bg-muted flex items-center justify-center text-xs text-muted-foreground">QR no disponible</div>
                @endif
                <p>Escanea para verificar</p>
                <p style="font-size: 8px;">{{ $verificationUrl }}</p>
            </div>

            <div class="signature">
                <div class="signature-line">Representante Legal</div>
            </div>
        </div>
    </div>
</body>
</html>