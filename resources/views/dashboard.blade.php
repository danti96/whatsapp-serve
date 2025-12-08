<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div x-data="{ selectedTab: 'groups' }" class="w-full">
                    <div x-on:keydown.right.prevent="$focus.wrap().next()"
                        x-on:keydown.left.prevent="$focus.wrap().previous()"
                        class="flex gap-2 overflow-x-auto border-b border-neutral-300 dark:border-neutral-700 bg-neutral-700"
                        role="tablist" aria-label="tab options">
                        <button x-on:click="selectedTab = 'groups'" x-bind:aria-selected="selectedTab === 'groups'"
                            x-bind:tabindex="selectedTab === 'groups' ? '0' : '-1'"
                            x-bind:class="selectedTab === 'groups' ?
                                'font-bold text-black border-b-2 border-black dark:border-white dark:text-white' :
                                'text-neutral-600 font-medium dark:text-neutral-300 dark:hover:border-b-neutral-300 dark:hover:text-white hover:border-b-2 hover:border-b-neutral-800 hover:text-neutral-900'"
                            class="flex h-min items-center gap-2 px-4 py-2 text-sm" type="button" role="tab"
                            aria-controls="tabpanelGroups">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                aria-hidden="true" class="size-4">
                                <path
                                    d="M10 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM6 8a2 2 0 1 1-4 0 2 2 0 0 1 4 0ZM1.49 15.326a.78.78 0 0 1-.358-.442 3 3 0 0 1 4.308-3.516 6.484 6.484 0 0 0-1.905 3.959c-.023.222-.014.442.025.654a4.97 4.97 0 0 1-2.07-.655ZM16.44 15.98a4.97 4.97 0 0 0 2.07-.654.78.78 0 0 0 .357-.442 3 3 0 0 0-4.308-3.517 6.484 6.484 0 0 1 1.907 3.96 2.32 2.32 0 0 1-.026.654ZM18 8a2 2 0 1 1-4 0 2 2 0 0 1 4 0ZM5.304 16.19a.844.844 0 0 1-.277-.71 5 5 0 0 1 9.947 0 .843.843 0 0 1-.277.71A6.975 6.975 0 0 1 10 18a6.974 6.974 0 0 1-4.696-1.81Z" />
                            </svg>
                            Iniciar
                        </button>
                        <button x-on:click="selectedTab = 'likes'" x-bind:aria-selected="selectedTab === 'likes'"
                            x-bind:tabindex="selectedTab === 'likes' ? '0' : '-1'"
                            x-bind:class="selectedTab === 'likes' ?
                                'font-bold text-black border-b-2 border-black dark:border-white dark:text-white' :
                                'text-neutral-600 font-medium dark:text-neutral-300 dark:hover:border-b-neutral-300 dark:hover:text-white hover:border-b-2 hover:border-b-neutral-800 hover:text-neutral-900'"
                            class="flex h-min items-center gap-2 px-4 py-2 text-sm" type="button" role="tab"
                            aria-controls="tabpanelLikes">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                aria-hidden="true" class="size-4">
                                <path
                                    d="m9.653 16.915-.005-.003-.019-.01a20.759 20.759 0 0 1-1.162-.682 22.045 22.045 0 0 1-2.582-1.9C4.045 12.733 2 10.352 2 7.5a4.5 4.5 0 0 1 8-2.828A4.5 4.5 0 0 1 18 7.5c0 2.852-2.044 5.233-3.885 6.82a22.049 22.049 0 0 1-3.744 2.582l-.019.01-.005.003h-.002a.739.739 0 0 1-.69.001l-.002-.001Z" />
                            </svg>
                            Mensajes
                        </button>
                    </div>
                    <div class="px-2 py-4 text-neutral-600 dark:text-neutral-300">
                        <div x-cloak x-show="selectedTab === 'groups'" id="tabpanelGroups" role="tabpanel"
                            aria-label="groups">

                            <div x-data="{
                                sessionName: '',
                                loading: false,
                                qrImage: '',
                                errorMsg: '',
                                statusSessionWhatsapp() {
                                    axios.get(`{{ route('whatsapp.status', ['name' => ':name']) }}`.replace(':name', sessionName))
                                        .then((response) => {
                                            console.log(JSON.stringify(response.data));
                                        })
                                        .catch((error) => {
                                            console.log(error);
                                        });
                                },
                                async iniciarSesion() {
                                    this.loading = true;
                                    this.errorMsg = '';
                                    this.qrImage = '';
                            
                                    try {
                                        let response = await axios.post(`{{ route('whatsapp.iniciar') }}`, {
                                            session_name: this.sessionName
                                        });
                            
                                        let data = response.data;
                            
                                        // Validar que venga el base64
                                        if (
                                            data.status === 'ok' &&
                                            data.image &&
                                            typeof data.image.qr_base64 === 'string' &&
                                            data.image.qr_base64.startsWith('data:image/png;base64')
                                        ) {
                                            this.qrImage = data.image.qr_base64;
                                            setTimeout(() => {
                                                this.statusSessionWhatsapp();
                                            }, 1500);
                                        } else {
                                            this.errorMsg = 'No se pudo obtener un QR válido. Inténtalo de nuevo.';
                                        }
                            
                                    } catch (error) {
                                        this.errorMsg = 'No se pudo iniciar la sesión o el servidor no responde.';
                                    }
                            
                                    this.loading = false;
                                }
                            }" class="max-w-md mx-auto mt-10 p-6 bg-white shadow rounded-lg">
                                <h2 class="text-xl font-bold mb-4">Iniciar Sesión WhatsApp</h2>

                                <!-- Formulario -->
                                <form @submit.prevent="iniciarSesion">
                                    <label class="block mb-2 text-sm font-semibold">Nombre de la sesión:</label>

                                    <input type="text" x-model="sessionName" class="w-full border rounded p-2 mb-3"
                                        placeholder="ej: mi_session" required>

                                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded w-full"
                                        :disabled="loading">
                                        <span x-show="!loading">Iniciar Sesión</span>
                                        <span x-show="loading">Cargando...</span>
                                    </button>
                                </form>

                                <!-- Mensajes de error -->
                                <p x-show="errorMsg" class="mt-4 text-red-600 font-semibold" x-text="errorMsg"></p>

                                <!-- QR -->
                                <div x-show="qrImage" class="mt-6 text-center">
                                    <h3 class="font-semibold mb-2">Escanea el QR para iniciar sesión:</h3>
                                    <img :src="qrImage" alt="QR Code" class="mx-auto border p-2 rounded">
                                </div>
                            </div>
                        </div>
                        <div x-cloak x-show="selectedTab === 'likes'" id="tabpanelLikes" role="tabpanel"
                            aria-label="likes">
                            <div x-data="{
                                to: '',
                                message: '',
                                response: '',
                                success: false,
                                session: '',
                                async sendMessage() {
                                    try {
                                        const res = await axios.post(`{{ route('whatsapp.sendmessage') }}`, {
                                            to: this.to,
                                            message: this.message,
                                            session: this.session
                                        });
                                        this.response = 'Mensaje enviado correctamente';
                                        this.success = true;
                                    } catch (err) {
                                        this.response = 'Error al enviar el mensaje';
                                        this.success = false;
                                    }
                                }
                            }">
                                <h2 class="text-2xl font-bold mb-6 text-gray-800">Enviar Mensaje WhatsApp</h2>

                                <div class="mb-4">
                                    <label class="block font-semibold text-gray-700">Nombre de la sesión:</label>
                                    <input type="text" x-model="session" placeholder="ej: mi_session"
                                        class="w-full mt-2 px-3 py-2 border rounded-lg focus:ring focus:ring-blue-200">
                                </div>
                                <div class="mb-4">
                                    <label class="block font-semibold text-gray-700">Número de Teléfono:</label>
                                    <input type="text" x-model="to" placeholder="593987286055"
                                        class="w-full mt-2 px-3 py-2 border rounded-lg focus:ring focus:ring-blue-200">
                                </div>

                                <div class="mb-4">
                                    <label class="block font-semibold text-gray-700">Mensaje:</label>
                                    <textarea x-model="message" rows="3" placeholder="Escribe el mensaje aquí..."
                                        class="w-full mt-2 px-3 py-2 border rounded-lg focus:ring focus:ring-blue-200"></textarea>
                                </div>

                                <button @click="sendMessage"
                                    class="bg-blue-600 text-white px-4 py-2 rounded-lg w-full font-semibold hover:bg-blue-700">
                                    Enviar Mensaje
                                </button>

                                <template x-if="response">
                                    <div class="mt-4 p-3 rounded-lg"
                                        :class="success ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'">
                                        <p x-text="response"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
</x-app-layout>
