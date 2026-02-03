<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Testuen itzultzailea</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; background-color: #f0f0f0; display: flex; flex-direction: column; align-items: center; padding-top: 20px; }
        .tabla-contenedor { border: 1px solid #666; padding: 5px; background-color: #eee; width: fit-content; }
        table { border-collapse: separate; border-spacing: 5px; background-color: #eee; }
        td { border: 1px solid #888; padding: 10px; background-color: #f9f9f9; vertical-align: middle; }
        .label-cell { font-weight: bold; width: 80px; }
        textarea { width: 300px; height: 60px; resize: none; font-family: Arial, sans-serif; }
        button { background-color: #e0e0e0; border: 1px solid #666; padding: 2px 10px; font-weight: bold; cursor: pointer; }
        .resultado-box { margin-top: 20px; width: 400px; border: 1px solid #666; background-color: #fff; padding: 10px; }
    </style>
</head>
<body>
    <h1>Testuen itzultzailea</h1>

    <div class="tabla-contenedor">
        <form method="POST" action="{{ route('translate') }}">
            @csrf {{-- IMPRESCINDIBLE EN LARAVEL PARA FORMULARIOS --}}
            <table>
                <tr>
                    <td class="label-cell">Testua</td>
                    <td><textarea name="texto">{{ $texto }}</textarea></td>
                </tr>
                <tr>
                    <td><input type="radio" name="idioma" value="Euskera" {{ $idioma == 'Euskera' ? 'checked' : '' }}></td>
                    <td>Euskera</td>
                </tr>
                <tr>
                    <td><input type="radio" name="idioma" value="Castellano" {{ $idioma == 'Castellano' ? 'checked' : '' }}></td>
                    <td>Castellano</td>
                </tr>
                <tr>
                    <td><input type="radio" name="idioma" value="Inglés" {{ $idioma == 'Inglés' ? 'checked' : '' }}></td>
                    <td>Inglés</td>
                </tr>
                <tr>
                    <td style="background-color: #eee;"></td>
                    <td><button type="submit">Itzuli</button></td>
                </tr>
            </table>
        </form>
    </div>

    @if($resultado)
        <div class="resultado-box">
            <strong>Emaitza (Resultado):</strong><br>
            {!! nl2br(e($resultado)) !!}
        </div>
    @endif
</body>
</html>