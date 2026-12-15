<?php

namespace App\Http\Controllers;

use App\Http\Requests\CodigoQrRequest;
use App\Models\CodigoQr;
use App\Services\GeneradorQr;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CodigoQrController extends Controller
{
    public function __construct(private GeneradorQr $generador) {}

    public function index(Request $request): View
    {
        $codigos = CodigoQr::buscar($request->query('q'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('codigos.index', compact('codigos'));
    }

    public function create(): View
    {
        return view('codigos.create', ['codigo' => new CodigoQr([
            'tipo' => 'url', 'tamano' => 300, 'margen' => 10,
            'color_qr' => '#000000', 'color_fondo' => '#ffffff', 'datos' => [],
        ])]);
    }

    public function store(CodigoQrRequest $request): RedirectResponse
    {
        $codigo = CodigoQr::create($this->atributos($request));

        return redirect()->route('codigos.show', $codigo)->with('ok', 'Código QR creado correctamente.');
    }

    public function show(CodigoQr $codigo): View
    {
        $imagen = $this->generador->generar($codigo->contenido, $codigo->opciones())->getDataUri();

        return view('codigos.show', compact('codigo', 'imagen'));
    }

    public function edit(CodigoQr $codigo): View
    {
        return view('codigos.edit', compact('codigo'));
    }

    public function update(CodigoQrRequest $request, CodigoQr $codigo): RedirectResponse
    {
        $codigo->update($this->atributos($request, $codigo));

        return redirect()->route('codigos.show', $codigo)->with('ok', 'Código QR actualizado.');
    }

    public function destroy(CodigoQr $codigo): RedirectResponse
    {
        if ($codigo->logo) {
            Storage::disk('local')->delete($codigo->logo);
        }
        $codigo->delete();

        return redirect()->route('codigos.index')->with('ok', 'Código QR eliminado.');
    }

    /** Vista previa (AJAX): devuelve el PNG como data URI sin guardar nada. */
    public function vistaPrevia(CodigoQrRequest $request): JsonResponse
    {
        $contenido = $this->generador->contenido($request->input('tipo'), $request->datosDelTipo());

        $opciones = $request->only('tamano', 'color_qr', 'color_fondo', 'margen');
        if ($request->hasFile('logo')) {
            $opciones['logo_absoluto'] = $request->file('logo')->getRealPath();
        } elseif (! $request->boolean('quitar_logo') && $request->filled('codigo_id')) {
            $opciones['logo'] = CodigoQr::find($request->integer('codigo_id'))?->logo;
        }

        return response()->json([
            'imagen' => $this->generador->generar($contenido, $opciones)->getDataUri(),
            'contenido' => $contenido,
        ]);
    }

    /** PNG en línea, para las miniaturas del listado. */
    public function imagen(CodigoQr $codigo): Response
    {
        $resultado = $this->generador->generar($codigo->contenido, $codigo->opciones());

        return response($resultado->getString(), 200, ['Content-Type' => $resultado->getMimeType()]);
    }

    public function png(CodigoQr $codigo): Response
    {
        return $this->descargar($codigo, 'png');
    }

    public function svg(CodigoQr $codigo): Response
    {
        return $this->descargar($codigo, 'svg');
    }

    /** PDF con un solo QR, su título y su contenido. */
    public function pdf(CodigoQr $codigo): Response
    {
        $imagen = $this->generador->generar($codigo->contenido, [...$codigo->opciones(), 'tamano' => 600])->getDataUri();

        return Pdf::loadView('pdf.individual', compact('codigo', 'imagen'))
            ->setPaper('a4')->setOption('isFontSubsettingEnabled', true)
            ->download($codigo->nombreArchivo().'.pdf');
    }

    /** Hoja A4 con los QR seleccionados en cuadrícula, lista para imprimir etiquetas. */
    public function pdfMultiple(Request $request): Response|RedirectResponse
    {
        $datos = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:60'],
            'ids.*' => ['integer', 'exists:codigos_qr,id'],
            'columnas' => ['nullable', 'integer', 'between:2,4'],
        ], ['ids.required' => 'Selecciona al menos un código QR para el PDF.']);

        $columnas = (int) ($datos['columnas'] ?? 3);
        $etiquetas = CodigoQr::whereIn('id', $datos['ids'])->orderBy('titulo')->get()
            ->map(fn (CodigoQr $codigo) => [
                'titulo' => $codigo->titulo,
                'imagen' => $this->generador->generar($codigo->contenido, [...$codigo->opciones(), 'tamano' => 400])->getDataUri(),
            ]);

        return Pdf::loadView('pdf.hoja', [
            'filas' => $etiquetas->chunk($columnas),
            'columnas' => $columnas,
        ])->setPaper('a4')->setOption('isFontSubsettingEnabled', true)->download('hoja-codigos-qr.pdf');
    }

    private function descargar(CodigoQr $codigo, string $formato): Response
    {
        $resultado = $this->generador->generar($codigo->contenido, $codigo->opciones(), $formato);

        return response($resultado->getString(), 200, [
            'Content-Type' => $resultado->getMimeType(),
            'Content-Disposition' => 'attachment; filename="'.$codigo->nombreArchivo().'.'.$formato.'"',
        ]);
    }

    /** Atributos a guardar: datos del tipo, contenido final y logo. */
    private function atributos(CodigoQrRequest $request, ?CodigoQr $codigo = null): array
    {
        $datos = $request->datosDelTipo();
        $atributos = [
            ...$request->safe()->only('titulo', 'tipo', 'tamano', 'color_qr', 'color_fondo', 'margen'),
            'datos' => $datos,
            'contenido' => $this->generador->contenido($request->input('tipo'), $datos),
        ];

        $logoAnterior = $codigo?->logo;
        if ($request->hasFile('logo')) {
            $atributos['logo'] = $request->file('logo')->store('logos', 'local');
        } elseif ($request->boolean('quitar_logo')) {
            $atributos['logo'] = null;
        }

        if ($logoAnterior && array_key_exists('logo', $atributos) && $atributos['logo'] !== $logoAnterior) {
            Storage::disk('local')->delete($logoAnterior);
        }

        return $atributos;
    }
}
