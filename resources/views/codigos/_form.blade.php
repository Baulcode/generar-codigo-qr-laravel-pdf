@php
    $datos = $codigo->datos ?? [];
    $dato = fn (string $campo, $defecto = '') => old("datos.$campo", $datos[$campo] ?? $defecto);
    $tipoActual = old('tipo', $codigo->tipo);
@endphp

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card mb-3">
            <div class="card-body">
                <div class="mb-3">
                    <label for="titulo" class="form-label">Título</label>
                    <input type="text" name="titulo" id="titulo" class="form-control @error('titulo') is-invalid @enderror"
                           value="{{ old('titulo', $codigo->titulo) }}" maxlength="120" placeholder="Ej.: Menú del restaurante" required>
                </div>

                <label class="form-label d-block">Tipo de QR</label>
                <div class="btn-group flex-wrap mb-3" role="group">
                    @foreach (\App\Models\CodigoQr::TIPOS as $valor => $nombre)
                        <input type="radio" class="btn-check" name="tipo" id="tipo-{{ $valor }}" value="{{ $valor }}" @checked($tipoActual === $valor)>
                        <label class="btn btn-outline-primary" for="tipo-{{ $valor }}">{{ $nombre }}</label>
                    @endforeach
                </div>

                <div class="campos-tipo" data-tipo="texto">
                    <label for="texto" class="form-label">Texto</label>
                    <textarea name="datos[texto]" id="texto" rows="3" class="form-control" maxlength="1000">{{ $dato('texto') }}</textarea>
                </div>

                <div class="campos-tipo" data-tipo="url">
                    <label for="url" class="form-label">URL</label>
                    <input type="url" name="datos[url]" id="url" class="form-control" value="{{ $dato('url') }}" placeholder="https://">
                </div>

                <div class="campos-tipo" data-tipo="whatsapp">
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Número con código de país</label>
                        <input type="text" name="datos[telefono]" id="telefono" class="form-control" value="{{ $dato('telefono') }}" placeholder="+34 600 123 456">
                    </div>
                    <label for="mensaje" class="form-label">Mensaje inicial (opcional)</label>
                    <textarea name="datos[mensaje]" id="mensaje" rows="2" class="form-control" maxlength="500">{{ $dato('mensaje') }}</textarea>
                </div>

                <div class="campos-tipo" data-tipo="email">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="datos[email]" id="email" class="form-control" value="{{ $dato('email') }}">
                    </div>
                    <div class="mb-3">
                        <label for="asunto" class="form-label">Asunto (opcional)</label>
                        <input type="text" name="datos[asunto]" id="asunto" class="form-control" value="{{ $dato('asunto') }}">
                    </div>
                    <label for="cuerpo" class="form-label">Mensaje (opcional)</label>
                    <textarea name="datos[cuerpo]" id="cuerpo" rows="2" class="form-control">{{ $dato('cuerpo') }}</textarea>
                </div>

                <div class="campos-tipo" data-tipo="wifi">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="ssid" class="form-label">Nombre de la red (SSID)</label>
                            <input type="text" name="datos[ssid]" id="ssid" class="form-control" value="{{ $dato('ssid') }}" maxlength="32">
                        </div>
                        <div class="col-md-6">
                            <label for="cifrado" class="form-label">Cifrado</label>
                            <select name="datos[cifrado]" id="cifrado" class="form-select">
                                @foreach (['WPA' => 'WPA/WPA2/WPA3', 'WEP' => 'WEP', 'nopass' => 'Sin contraseña'] as $valor => $nombre)
                                    <option value="{{ $valor }}" @selected($dato('cifrado', 'WPA') === $valor)>{{ $nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="clave" class="form-label">Contraseña</label>
                            <input type="text" name="datos[clave]" id="clave" class="form-control" value="{{ $dato('clave') }}" maxlength="63">
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check">
                                <input type="hidden" name="datos[oculta]" value="0">
                                <input type="checkbox" name="datos[oculta]" id="oculta" value="1" class="form-check-input" @checked($dato('oculta'))>
                                <label for="oculta" class="form-check-label">Red oculta</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white fw-semibold">Diseño</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <label for="tamano" class="form-label">Tamaño: <span id="tamano-valor">{{ old('tamano', $codigo->tamano) }}</span> px</label>
                    <input type="range" name="tamano" id="tamano" class="form-range" min="100" max="1000" step="10" value="{{ old('tamano', $codigo->tamano) }}">
                </div>
                <div class="col-md-6">
                    <label for="margen" class="form-label">Margen: <span id="margen-valor">{{ old('margen', $codigo->margen) }}</span> px</label>
                    <input type="range" name="margen" id="margen" class="form-range" min="0" max="50" value="{{ old('margen', $codigo->margen) }}">
                </div>
                <div class="col-6 col-md-3">
                    <label for="color_qr" class="form-label">Color del QR</label>
                    <input type="color" name="color_qr" id="color_qr" class="form-control form-control-color" value="{{ old('color_qr', $codigo->color_qr) }}">
                </div>
                <div class="col-6 col-md-3">
                    <label for="color_fondo" class="form-label">Fondo</label>
                    <input type="color" name="color_fondo" id="color_fondo" class="form-control form-control-color" value="{{ old('color_fondo', $codigo->color_fondo) }}">
                </div>
                <div class="col-md-6">
                    <label for="logo" class="form-label">Logo en el centro (PNG/JPG, máx. 1 MB)</label>
                    <input type="file" name="logo" id="logo" class="form-control" accept="image/png,image/jpeg">
                    @if ($codigo->logo)
                        <div class="form-check mt-2">
                            <input type="checkbox" name="quitar_logo" id="quitar_logo" value="1" class="form-check-input">
                            <label for="quitar_logo" class="form-check-label">Quitar el logo actual</label>
                        </div>
                    @endif
                </div>
                <div class="col-12 small text-muted">
                    Consejo: usa un color oscuro sobre fondo claro para que cualquier móvil lo lea sin problemas.
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card position-sticky" style="top:1rem">
            <div class="card-header bg-white fw-semibold">Vista previa</div>
            <div class="card-body text-center">
                <img id="preview" class="qr-preview" alt="Vista previa del código QR" hidden>
                <p id="preview-aviso" class="text-muted my-5">Completa los datos para ver el QR.</p>
                <p id="preview-contenido" class="small text-muted text-break mb-0"></p>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-check-lg"></i> {{ $boton }}</button>
                <a href="{{ route('codigos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
(() => {
    const form = document.getElementById('form-qr');
    const img = document.getElementById('preview');
    const aviso = document.getElementById('preview-aviso');
    const textoContenido = document.getElementById('preview-contenido');
    let espera;

    // Muestra solo los campos del tipo elegido y desactiva los demás.
    function mostrarCampos() {
        const tipo = form.querySelector('[name=tipo]:checked')?.value;
        form.querySelectorAll('.campos-tipo').forEach(bloque => {
            const activo = bloque.dataset.tipo === tipo;
            bloque.hidden = !activo;
            bloque.querySelectorAll('input, textarea, select').forEach(campo => campo.disabled = !activo);
        });
        document.getElementById('clave').disabled = tipo !== 'wifi' || document.getElementById('cifrado').value === 'nopass';
    }

    async function vistaPrevia() {
        const datos = new FormData(form);
        datos.delete('_method');
        const respuesta = await fetch(@json(route('codigos.vista-previa')), {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
            body: datos,
        });
        const json = await respuesta.json();
        if (respuesta.ok) {
            img.src = json.imagen;
            img.style.maxWidth = form.tamano.value + 'px';
            img.hidden = false;
            aviso.hidden = true;
            textoContenido.textContent = json.contenido;
        } else {
            img.hidden = true;
            aviso.hidden = false;
            aviso.textContent = Object.values(json.errors ?? {}).flat()[0] ?? 'No se pudo generar la vista previa.';
            textoContenido.textContent = '';
        }
    }

    function programarVistaPrevia() {
        clearTimeout(espera);
        espera = setTimeout(vistaPrevia, 400);
    }

    form.addEventListener('input', e => {
        if (e.target.id === 'tamano') document.getElementById('tamano-valor').textContent = e.target.value;
        if (e.target.id === 'margen') document.getElementById('margen-valor').textContent = e.target.value;
        programarVistaPrevia();
    });
    form.addEventListener('change', () => { mostrarCampos(); programarVistaPrevia(); });

    mostrarCampos();
    vistaPrevia();
})();
</script>
@endpush
