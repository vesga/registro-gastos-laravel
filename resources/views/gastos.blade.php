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
        /* Efecto de cristal para las tarjetas */
        .glass-card { 
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        /* Personalización de la barra de desplazamiento */
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
    </style>
</head>
<body class="text-slate-200 min-h-screen">

    <div class="max-w-6xl mx-auto px-6 py-10">
        
        <header class="flex justify-between items-center mb-12">
            <div>
                <h1 class="text-blue-500 text-xs font-black uppercase tracking-[0.3em]">Gestión de Activos</h1>
                <p class="text-3xl font-extrabold text-white mt-1">Mi Panel de Gastos</p>
            </div>
            <div class="flex items-center gap-4 bg-slate-800/50 p-2 rounded-2xl border border-slate-700">
                <div class="h-10 w-10 rounded-xl bg-blue-600 flex items-center justify-center shadow-lg shadow-blue-500/20">
                    <i class="fas fa-wallet text-white"></i>
                </div>
                <div class="pr-4">
                    <p class="text-[10px] text-slate-500 font-bold uppercase">Estado</p>
                    <p class="text-xs font-bold text-emerald-400">En línea</p>
                </div>
            </div>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <div class="lg:col-span-4 space-y-6">
                
                <div class="bg-gradient-to-br from-blue-600 via-indigo-700 to-indigo-900 rounded-[2.5rem] p-8 relative overflow-hidden shadow-2xl shadow-blue-900/40">
                    <div class="relative z-10">
                        <div class="flex justify-between items-start mb-10">
                            <span class="text-blue-100/80 text-sm font-semibold tracking-wide">Total Acumulado</span>
                            <i class="fas fa-wifi rotate-90 text-blue-200/50"></i>
                        </div>
                        <h2 class="text-5xl font-black text-white tracking-tighter mb-8">
                            ${{ number_format($total, 2) }}
                        </h2>
                        <div class="flex justify-between items-center">
                            <p class="text-blue-100/60 text-[10px] font-bold uppercase tracking-widest">
                                Movimientos: <span class="text-white text-sm ml-1">{{ count($gastos) }}</span>
                            </p>
                            <div class="flex -space-x-2">
                                <div class="w-8 h-8 rounded-full bg-red-500/80 border-2 border-indigo-900"></div>
                                <div class="w-8 h-8 rounded-full bg-yellow-500/80 border-2 border-indigo-900"></div>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -right-16 -top-16 h-64 w-64 bg-white/10 rounded-full blur-3xl"></div>
                </div>

                <div class="glass-card rounded-[2rem] p-8">
                    <h3 class="text-white font-bold mb-6 flex items-center gap-2">
                        <i class="fas fa-plus-circle text-blue-500"></i> Nuevo Registro
                    </h3>
                    
                    <form action="/gastos" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase ml-1 mb-2 block">Descripción</label>
                            <input type="text" name="descripcion" placeholder="Ej. Mercado Semanal" required
                                class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl px-5 py-3.5 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all text-white placeholder:text-slate-600">
                        </div>
                        
                        <div>
                            <label class="text-[10px] font-bold text-slate-500 uppercase ml-1 mb-2 block">Monto ($)</label>
                            <input type="number" step="0.01" name="monto" placeholder="0.00" required
                                class="w-full bg-slate-900/50 border border-slate-700 rounded-2xl px-5 py-3.5 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all text-white text-lg font-bold">
                        </div>

                        <button type="submit" 
                            class="w-full bg-white hover:bg-blue-500 text-slate-900 hover:text-white font-black py-4 rounded-2xl transition-all duration-300 shadow-xl active:scale-95 transform">
                            AGREGAR GASTO
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-8">
                <div class="glass-card rounded-[2.5rem] p-8 h-full flex flex-col">
                    <div class="flex items-center justify-between mb-10">
                        <div>
                            <h3 class="text-xl font-bold text-white tracking-tight">Historial de Gastos</h3>
                            <p class="text-xs text-slate-500 mt-1 font-medium italic">Transacciones recientes</p>
                        </div>
                        <div class="h-10 w-10 rounded-full bg-slate-800 flex items-center justify-center text-slate-400 border border-slate-700">
                            <i class="fas fa-list-ul text-xs"></i>
                        </div>
                    </div>

                    <div class="space-y-3 overflow-y-auto max-h-[550px] pr-4 custom-scrollbar flex-grow">
                        @forelse($gastos as $gasto)
                            <div class="flex items-center justify-between p-5 bg-slate-800/40 border border-slate-700/50 rounded-3xl group hover:bg-slate-800/80 transition-all duration-300">
                                <div class="flex items-center gap-5">
                                    <div class="h-14 w-14 rounded-2xl bg-slate-900 flex items-center justify-center text-blue-500 group-hover:bg-blue-600 group-hover:text-white transition-all shadow-inner border border-slate-700/50">
                                        <i class="fas fa-shopping-bag"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-100 text-lg tracking-tight">{{ $gasto['descripcion'] }}</p>
                                        <div class="flex items-center gap-2 mt-1">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                            <p class="text-[10px] text-slate-500 font-black uppercase tracking-widest">Liquidado</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-xl font-black text-white">-${{ number_format($gasto['monto'], 2) }}</p>
                                    <p class="text-[9px] font-bold text-slate-600 tracking-tighter">ID: {{ rand(1000, 9999) }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="flex flex-col items-center justify-center py-24 opacity-20">
                                <i class="fas fa-folder-open text-7xl mb-6 text-slate-500"></i>
                                <p class="text-lg font-bold tracking-[0.2em] uppercase italic">Sin datos registrados</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>