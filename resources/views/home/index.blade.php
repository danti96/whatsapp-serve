<x-app-layout>
    <div class="flex justify-center">
        <div
            class="w-full max-w-4xl rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
            <div class="px-5 py-4 sm:px-6 sm:py-5">
                <h3 class="text-base font-medium text-gray-800 dark:text-white/90">
                    PERFIL DE BIENESTAR ESTUDIANTIL
                </h3>
            </div>

            <div class="space-y-6 border-t border-gray-100 p-5 sm:p-6 dark:border-gray-800">
                <form action="#">
                    <!-- Nombres -->
                    <div class="mb-4">
                        <label for="nombres" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Nombres
                        </label>
                        <input type="text" name="nombres" required
                            class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                            placeholder="Juan ">
                    </div>

                    <!-- Apellidos -->
                    <div class="mb-4">
                        <label for="apellidos"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Apellidos
                        </label>
                        <input type="text" name="apellidos" required
                            class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                            placeholder="Gómez">
                    </div>

                    <!-- Edad -->
                    <div class="mb-4">
                        <label for="edada" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Edad
                        </label>
                        <input type="number" name="edad" required
                            class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                            placeholder="18">
                    </div>

                    <!-- Fecha de nacimiento -->
                    <div class="mb-4">
                        <label for="fecha_nacimiento"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Fecha de nacimiento
                        </label>

                        <input type="date" name="fecha_nacimiento" required
                            class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                    </div>

                    <!-- Género -->
                    <div class="mb-4">
                        <label for="genero" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Género
                        </label>

                        <select name="genero" required
                            class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 pr-11 text-sm text-gray-800 focus:border-brand-300 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option value="">Seleccione una opción</option>
                            <option>Femenino</option>
                            <option>Masculino</option>
                            <option>Otro</option>
                            <option>Prefiero no decirlo</option>
                        </select>
                    </div>

                    <!-- Carrera -->
                    <div class="mb-4">
                        <label for="carrera" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Carrera o Programa Educativo
                        </label>
                        <input type="text" name="carrera" required placeholder="Ingeniería en Software"
                            class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                    </div>

                    <!-- Estado emocional actual -->
                    <div class="mb-4">
                        <label for="estado_emocional"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            ¿Cómo describirías tu estado emocional actual?
                        </label>
                        <select name="estado_emocional" required
                            class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 pr-11 text-sm text-gray-800 focus:border-brand-300 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option value="">Seleccione una opción</option>
                            <option>Tranquilo/a</option>
                            <option>Ansioso/a</option>
                            <option>Triste</option>
                            <option>Estresado/a</option>
                            <option>Motivado/a</option>
                            <option>No estoy seguro/a</option>
                        </select>
                    </div>

                    <!-- Situaciones que afectan el bienestar -->
                    <div class="mb-4">
                        <label for="afectando_bienestar"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            ¿Qué situaciones están afectando tu bienestar?
                        </label>
                        <textarea name="afectando_bienestar" required
                            class="dark:bg-dark-900 shadow-theme-xs w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                            rows="3" placeholder="Ejemplo: estrés académico, problemas familiares, relaciones sociales, etc."></textarea>
                    </div>

                    <!-- Preferencia de apoyo -->
                    <div class="mb-4">
                        <label for="tipo_apoyo"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            ¿Qué tipo de apoyo te gustaría recibir?
                        </label>
                        <select name="tipo_apoyo" required
                            class="dark:bg-dark-900 shadow-theme-xs h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 pr-11 text-sm text-gray-800 focus:border-brand-300 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
                            <option>Orientación emocional</option>
                            <option>Consejería psicológica</option>
                            <option>Acompañamiento académico</option>
                            <option>Apoyo en habilidades socioemocionales</option>
                            <option>No estoy seguro/a</option>
                        </select>
                    </div>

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
