<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finance Flow | Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #0f172a;
        }
        .glass-card { 
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
    </style>
</head>

<body class="text-slate-200 min-h-screen">

<div class="max-w-6xl mx-auto px-6 py-10">
    
    <header class="flex justify-between items-center mb-12">
        <div>
            <h1 class="text-blue-500 text-xs font-black uppercase tracking-[0.3em]">
                Gestión de Activos
            </h1>
            <p class="text-3xl font-extrabold text-white mt-1">
                Mi Panel de Gastos
            </p>
        </div>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- IZQUIERDA -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- TOTAL -->
            <div class="bg-gradient-to-br from-blue-600 via-indigo-700 to-indigo-900 rounded-[2.5rem] p-8 shadow-2xl shadow-blue-900/40">
                <h2 class="text-5xl font-black text-white mb-4">
                    ${{ number_format($total, 2) }}
                </h2>

                <p class="text-xs text-blue-100 uppercase">
                    Movimientos: {{ count($gastos) }}
                </p>
            </div>

            <!-- FORM -->
            <div class="glass-card rounded-[2rem] p-8">
                <h3 class="text-white font-bold mb-6">
                    Nuevo Registro
                </h3>
                
                <form action="{{ route('gastos.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="text-xs text-slate-400 block mb-1">
                            Descripción
                        </label>
                        <input type="text" name="descripcion" required
                            class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2 text-white">
                    </div>
                    
                    <div>
                        <label class="text-xs text-slate-400 block mb-1">
                            Monto
                        </label>
                        <input type="number" step="0.01" name="monto" required
                            class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-2 text-white">
                    </div>

                    <button type="submit" 
                        class="w-full bg-white text-black font-bold py-3 rounded-xl hover:bg-blue-500 hover:text-white transition">
                        AGREGAR
                    </button>
                </form>
            </div>
        </div>

        <!-- DERECHA -->
        <div class="lg:col-span-8">
            <div class="glass-card rounded-[2.5rem] p-8">
                
                <h3 class="text-xl font-bold text-white mb-6">
                    Historial de Gastos
                </h3>

                <div class="space-y-4">
                    @forelse($gastos as $gasto)
                        <div class="flex justify-between items-center bg-slate-800 p-4 rounded-2xl">
                            
                            <div>
                                <p class="font-bold text-white">
                                    {{ $gasto['descripcion'] }}
                                </p>

                                <p class="text-xs text-slate-400">
                                    ID: {{ $gasto['id'] ?? '---' }}
                                </p>
                            </div>

                            <div class="text-right">
                                <p class="font-black text-white">
                                    -${{ number_format($gasto['monto'], 2) }}
                                </p>

                                @if(isset($gasto['id']))
                                    <form action="{{ route('gastos.destroy', $gasto['id']) }}" method="POST" class="mt-2">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                            class="text-xs text-red-400 hover:text-red-600 font-bold">
                                            Eliminar
                                        </button>
                                    </form>
                                @endif
                            </div>

                        </div>
                    @empty
                        <p class="text-slate-500 text-center">
                            Sin gastos registrados
                        </p>
                    @endforelse
                </div>

            </div>
        </div>

    </div>
</div>

</body>
</html>