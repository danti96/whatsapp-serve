<x-app-layout>

    @if (session('success'))
        <div class="p-3 bg-green-200 text-green-800 rounded mb-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-center">
        <div
            class="w-full max-w-4xl rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="px-5 py-4 sm:px-6 sm:py-5">
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                    PERFIL DE BIENESTAR ESTUDIANTIL
                </h3>
            </div>

            <div class="space-y-6 border-t border-gray-100 p-5 sm:p-6 dark:border-gray-800">



                <form method="POST" action="{{ route('bienestar.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="font-semibold">Nombres</label>
                        <input type="text" name="nombres" class="w-full border p-2 rounded"
                            value="{{ old('nombres', $perfil->nombres ?? '') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="font-semibold">Apellidos</label>
                        <input type="text" name="apellidos" class="w-full border p-2 rounded"
                            value="{{ old('apellidos', $perfil->apellidos ?? '') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="font-semibold">Edad</label>
                        <input type="number" name="edad" class="w-full border p-2 rounded" min="10"
                            max="100" value="{{ old('edad', $perfil->edad ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label class="font-semibold">Fecha de nacimiento</label>
                        <input type="date" name="fecha_nacimiento" class="w-full border p-2 rounded"
                            value="{{ old('fecha_nacimiento', $perfil->fecha_nacimiento ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label class="font-semibold">Género</label>
                        <select name="genero" class="w-full border p-2 rounded">
                            <option value="">Seleccione una opción</option>
                            <option value="masculino"
                                {{ old('genero', $perfil->genero ?? '') == 'masculino' ? 'selected' : '' }}>
                                Masculino</option>
                            <option value="femenino"
                                {{ old('genero', $perfil->genero ?? '') == 'femenino' ? 'selected' : '' }}>
                                Femenino</option>
                            <option value="otro" {{ old('genero', $perfil->genero ?? '') == 'otro' ? 'selected' : '' }}>
                                Otro
                            </option>
                            <option value="prefiero_no_decir"
                                {{ old('genero', $perfil->genero ?? '') == 'prefiero_no_decir' ? 'selected' : '' }}>
                                Prefiero
                                no decir
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="font-semibold">Carrera o Programa Educativo</label>
                        <input type="text" name="carrera_programa" class="w-full border p-2 rounded"
                            value="{{ old('carrera_programa', $perfil->carrera_programa ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label class="font-semibold">Estado emocional actual</label>
                        <select name="estado_emocional_actual" class="w-full border p-2 rounded">
                            <option value="">Seleccione una opción</option>
                            <option value="estresado"
                                {{ old('estado_emocional_actual', $perfil->estado_emocional_actual ?? '') == 'estresado' ? 'selected' : '' }}>
                                Estresado</option>
                            <option value="ansioso"
                                {{ old('estado_emocional_actual', $perfil->estado_emocional_actual ?? '') == 'ansioso' ? 'selected' : '' }}>
                                Ansioso</option>
                            <option value="tranquilo"
                                {{ old('estado_emocional_actual', $perfil->estado_emocional_actual ?? '') == 'tranquilo' ? 'selected' : '' }}>
                                Tranquilo</option>
                            <option value="desmotivado"
                                {{ old('estado_emocional_actual', $perfil->estado_emocional_actual ?? '') == 'desmotivado' ? 'selected' : '' }}>
                                Desmotivado</option>
                            <option value="feliz"
                                {{ old('estado_emocional_actual', $perfil->estado_emocional_actual ?? '') == 'feliz' ? 'selected' : '' }}>
                                Feliz</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="font-semibold">¿Qué situaciones están afectando tu bienestar?</label>
                        <textarea name="situaciones_afectan" class="w-full border p-2 rounded" rows="3">{{ old('situaciones_afectan', $perfil->situaciones_afectan ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="font-semibold">¿Qué tipo de apoyo te gustaría recibir?</label>
                        <input type="text" name="tipo_apoyo" class="w-full border p-2 rounded"
                            value="{{ old('tipo_apoyo', $perfil->tipo_apoyo ?? '') }}">
                    </div>

                    <!-- ====== Chat Box End -->

                    <!-- Botones -->
                    <div class="flex justify-end pt-4">
                        <button type="submit"
                            class="whitespace-nowrap rounded-sm bg-sky-700 border border-sky-700 px-4 py-2 text-sm font-medium tracking-wide text-white transition hover:opacity-75 text-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-700 active:opacity-100 active:outline-offset-0 disabled:opacity-75 disabled:cursor-not-allowed dark:bg-sky-600 dark:border-sky-600 dark:text-white dark:focus-visible:outline-sky-600">Guardar
                            Perfil</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

</x-app-layout>
