<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Hoja de códigos QR</title>
    @php $ancho = ['2' => 8, '3' => 5.4, '4' => 4][$columnas] ?? 5.4; @endphp
    <style>
        @page { margin: 1cm; }
        body { font-family: DejaVu Sans, sans-serif; color: #222; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        td { width: {{ 100 / $columnas }}%; text-align: center; vertical-align: top; padding: .3cm; border: 1px dashed #ccc; }
        tr { page-break-inside: avoid; }
        img { width: {{ $ancho }}cm; height: {{ $ancho }}cm; }
        .titulo { font-size: {{ $columnas > 3 ? 8 : 10 }}pt; margin-top: .15cm; word-wrap: break-word; }
    </style>
</head>
<body>
    <table>
        @foreach ($filas as $fila)
            <tr>
                @foreach ($fila as $etiqueta)
                    <td>
                        <img src="{{ $etiqueta['imagen'] }}" alt="QR">
                        <div class="titulo">{{ $etiqueta['titulo'] }}</div>
                    </td>
                @endforeach
                @for ($i = $fila->count(); $i < $columnas; $i++)
                    <td style="border:none"></td>
                @endfor
            </tr>
        @endforeach
    </table>
</body>
</html>
