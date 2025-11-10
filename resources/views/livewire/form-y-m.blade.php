<div class="max-w-2xl mx-auto mt-8 space-y-4">
    <h2 class="mb-4 text-4xl font-extrabold text-center text-gray-900 dark:text-white">REALIZACIÓN DE SERVICIO</h2>
    <form wire:submit.prevent="save" enctype="multipart/form-data">
        @csrf

        <!-- Correo en una card -->
        <div class="bg-white dark:bg-box-dark rounded-10 shadow p-5 mb-4 border border-gray-200">
            <div class="mb-[15px]">
                <label for="correo" class="inline-flex items-center w-[178px] mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">CORREO ELECTRÓNICO</label>
                <input type="email" id="correo" wire:model="correo"
                class=" rounded-4 border-normal border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark w-full focus:ring-primary focus:border-primary" placeholder="example@gmail.com" required>
                @error('correo') <span class="text-danger text-md">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Tipo de servicio en una card -->
        <div class="bg-white dark:bg-box-dark rounded-10 shadow p-5 mb-4 border border-gray-200">
            <label for="tipo_servicio" class="inline-flex items-center w-[178px] mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">TIPO DE SERVICIO</label>
            <select wire:model.live="tipo_servicio" 
            class="bg-white py-3 px-4 w-full capitalize [&~span]:top-[15px] [&~span]:w-[15px] [&~span]:h-[15px] [&~span]:text-body dark:[&~span]:text-white text-light dark:text-subtitle-dark border-normal dark:border-box-dark-up border-1 rounded-4 dark:bg-box-dark-up outline-none ltr:[&~span]:right-[0.75rem] rtl:[&~span]:left-[0.75rem] rtl:[&~span]:right-auto" data-te-class-notch-leading="!border-0 !shadow-none group-data-[te-input-focused]:shadow-none group-data-[te-input-focused]:border-none" data-te-class-notch-middle="!border-0 !shadow-none !outline-none" data-te-class-notch-trailing="!border-0 !shadow-none !outline-none" required>
                <option value="">SELECCIONA UNA OPCIÓN</option>
                <option value="CONTADO">DE CONTADO</option>
                <option value="CREDITO">CRÉDITO</option>
            </select>
            @error('tipo_servicio') <span class="text-danger text-md">{{ $message }}</span> @enderror
        </div>

        <!-- Credito, condicional -->
        @if($tipo_servicio === 'CREDITO')
            <!-- CLiente en una card -->
            <div class="bg-white dark:bg-box-dark rounded-10 shadow p-5 mb-4 border border-gray-200">
                <label for="cliente_id" class="inline-flex items-center w-[178px] mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">CLIENTE</label>
                <select wire:model.live="cliente_id"
                    class="bg-white py-3 px-4 w-full capitalize [&~span]:top-[15px] [&~span]:w-[15px] [&~span]:h-[15px] [&~span]:text-body dark:[&~span]:text-white text-light dark:text-subtitle-dark border-normal dark:border-box-dark-up border-1 rounded-4 dark:bg-box-dark-up outline-none ltr:[&~span]:right-[0.75rem] rtl:[&~span]:left-[0.75rem] rtl:[&~span]:right-auto" data-te-class-notch-leading="!border-0 !shadow-none group-data-[te-input-focused]:shadow-none group-data-[te-input-focused]:border-none" data-te-class-notch-middle="!border-0 !shadow-none !outline-none" data-te-class-notch-trailing="!border-0 !shadow-none !outline-none" required>
                    <option value="">SELECCIONA UNA OPCIÓN</option>
                    @foreach($clientes ?? [] as $cliente)
                        <option value="{{ $cliente->id }}">{{ $cliente->name }}</option>
                    @endforeach
                </select>
                @error('cliente_id') <span class="text-danger text-md">{{ $message }}</span> @enderror
            </div>

            <div class="bg-white dark:bg-box-dark rounded-10 shadow p-5 mb-4 border border-gray-200">
                <!-- Confirmacion del valor del servicio en una card -->
                <div class="mb-[15px]">
                    <label for="valor_servicio" class="inline-flex items-center w-full mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">CONFIRMACIÓN DEL VALOR DEL SERVICIO A CREDITO</label>
                    <input type="tel" id="valor_servicio" wire:model="valor_servicio"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                    class=" rounded-4 border-normal border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark w-full focus:ring-primary focus:border-primary" placeholder="40000" required>
                    @error('valor_servicio') <span class="text-danger text-md">{{ $message }}</span> @enderror
                </div>
                <!-- Observaciones en una card -->
                <div class="mb-[15px]">
                    <label for="observaciones" class="inline-flex items-center w-full mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">OBSERVACIONES</label>
                    <input type="text" id="observaciones" wire:model="observaciones"
                    class=" rounded-4 border-normal border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark w-full focus:ring-primary focus:border-primary" placeholder="Hola..." >
                    @error('observaciones') <span class="text-danger text-md">{{ $message }}</span> @enderror
                </div>
            </div>
        @endif

        <!-- Credito, condicional -->
        @if($tipo_servicio === 'CONTADO')
            <!-- Número de telefono en una card -->
            <div class="bg-white dark:bg-box-dark rounded-10 shadow p-5 mb-4 border border-gray-200">
                <label for="telefono_cliente" class="inline-flex items-center w-full mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">NÚMERO DE TELÉFONO DEL CLIENTE</label>
                <input type="tel" id="telefono_cliente" wire:model="telefono_cliente"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                    class=" rounded-4 border-normal border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark w-full focus:ring-primary focus:border-primary" placeholder="3100000000" required>
                @error('telefono_cliente') <span class="text-danger text-md">{{ $message }}</span> @enderror
            </div>

            <div class="bg-white dark:bg-box-dark rounded-10 shadow p-5 mb-4 border border-gray-200">
                <!--  Nombre del cliente en una card -->
                <div class="mb-[15px]">
                    <label for="nombre_cliente" class="inline-flex items-center w-full mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">NOMBRE DEL CLIENTE</label>
                    <input type="text" id="nombre_cliente" wire:model="nombre_cliente"
                    class=" rounded-4 border-normal border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark w-full focus:ring-primary focus:border-primary" placeholder="Juanito Alfonso" required>
                    @error('nombre_cliente') <span class="text-danger text-md">{{ $message }}</span> @enderror
                </div>
                <!-- Pregunta condicional 2 -->
                <div class="mb-[15px]">
                    <label for="forma_pago" class="inline-flex items-center w-[178px] mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">FORMA DE PAGO</label>
                    <select wire:model.live="forma_pago"
                        class="bg-white py-3 px-4 w-full capitalize [&~span]:top-[15px] [&~span]:w-[15px] [&~span]:h-[15px] [&~span]:text-body dark:[&~span]:text-white text-light dark:text-subtitle-dark border-normal dark:border-box-dark-up border-1 rounded-4 dark:bg-box-dark-up outline-none ltr:[&~span]:right-[0.75rem] rtl:[&~span]:left-[0.75rem] rtl:[&~span]:right-auto" data-te-class-notch-leading="!border-0 !shadow-none group-data-[te-input-focused]:shadow-none group-data-[te-input-focused]:border-none" data-te-class-notch-middle="!border-0 !shadow-none !outline-none" data-te-class-notch-trailing="!border-0 !shadow-none !outline-none" required>
                        <option value="">SELECCIONA UNA OPCIÓN</option>
                        <option value="EFECTIVO">EFECTIVO</option>
                        <option value="CONSIGNACION">CONSIGNACIÓN CUENTA YM</option>
                    </select>
                    @error('forma_pago') <span class="text-danger text-md">{{ $message }}</span> @enderror
                </div>
            </div>
        @endif

        <!-- Condicional 2: si pagan en efectivo -->
        @if($forma_pago === 'EFECTIVO')
            <!-- Valor del servicio en una card -->
            <div class="bg-white dark:bg-box-dark rounded-10 shadow p-5 mb-4 border border-gray-200">
                <label for="valor_servicio" class="inline-flex items-center w-[178px] mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">VALOR DEL SERVICIO</label>
                <input type="tel" id="valor_servicio" wire:model="valor_servicio"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                    class=" rounded-4 border-normal border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark w-full focus:ring-primary focus:border-primary" placeholder="3100000000" required>
                @error('valor_servicio') <span class="text-danger text-md">{{ $message }}</span> @enderror
            </div>

            <div class="bg-white dark:bg-box-dark rounded-10 shadow p-5 mb-4 border border-gray-200">
                <!--  Observaciones en una card -->
                <div class="mb-[15px]">
                    <label for="observaciones" class="inline-flex items-center w-full mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">OBSERVACIONES</label>
                    <input type="text" id="observaciones" wire:model="observaciones"
                    class=" rounded-4 border-normal border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark w-full focus:ring-primary focus:border-primary" placeholder="Hola...">
                    @error('observaciones') <span class="text-danger text-md">{{ $message }}</span> @enderror
                </div>
                <!-- Pregunta deuda con cliente en una card -->
                <div class="mb-[15px]">
                    <label for="deuda_con_cliente" class="inline-flex items-center w-[178px] mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">LE DEBES AL CLIENTE?</label>
                    <select wire:model.live="deuda_con_cliente"
                        class="bg-white py-3 px-4 w-full capitalize [&~span]:top-[15px] [&~span]:w-[15px] [&~span]:h-[15px] [&~span]:text-body dark:[&~span]:text-white text-light dark:text-subtitle-dark border-normal dark:border-box-dark-up border-1 rounded-4 dark:bg-box-dark-up outline-none ltr:[&~span]:right-[0.75rem] rtl:[&~span]:left-[0.75rem] rtl:[&~span]:right-auto" data-te-class-notch-leading="!border-0 !shadow-none group-data-[te-input-focused]:shadow-none group-data-[te-input-focused]:border-none" data-te-class-notch-middle="!border-0 !shadow-none !outline-none" data-te-class-notch-trailing="!border-0 !shadow-none !outline-none" required>
                        <option value="">SELECCIONA UNA OPCIÓN</option>
                        <option value="SI">SI</option>
                        <option value="NO">NO</option>
                    </select>
                    @error('deuda_con_cliente') <span class="text-danger text-md">{{ $message }}</span> @enderror
                </div>
                <!-- Valor de la deuda en una card -->
                <div class="mb-[15px]">
                    <label for="valor_dc" class="inline-flex items-center w-full mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">VALOR DC</label>
                    <input type="tel" id="valor_dc" wire:model="valor_dc"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                    class=" rounded-4 border-normal border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark w-full focus:ring-primary focus:border-primary" placeholder="40000">
                    @error('valor_dc') <span class="text-danger text-md">{{ $message }}</span> @enderror
                </div>
                <!-- Pregunta si el cliente debe en una card -->
                <div class="mb-[15px]">
                    <label for="cliente_te_debe" class="inline-flex items-center w-[178px] mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">EL CLIENTE TE DEBE?</label>
                    <select wire:model.live="cliente_te_debe"
                        class="bg-white py-3 px-4 w-full capitalize [&~span]:top-[15px] [&~span]:w-[15px] [&~span]:h-[15px] [&~span]:text-body dark:[&~span]:text-white text-light dark:text-subtitle-dark border-normal dark:border-box-dark-up border-1 rounded-4 dark:bg-box-dark-up outline-none ltr:[&~span]:right-[0.75rem] rtl:[&~span]:left-[0.75rem] rtl:[&~span]:right-auto" data-te-class-notch-leading="!border-0 !shadow-none group-data-[te-input-focused]:shadow-none group-data-[te-input-focused]:border-none" data-te-class-notch-middle="!border-0 !shadow-none !outline-none" data-te-class-notch-trailing="!border-0 !shadow-none !outline-none" required>
                        <option value="">SELECCIONA UNA OPCIÓN</option>
                        <option value="SI">SI</option>
                        <option value="NO">NO</option>
                    </select>
                    @error('cliente_te_debe') <span class="text-danger text-md">{{ $message }}</span> @enderror
                </div>
                <!-- Valor de la deuda del cliente en una card -->
                <div class="mb-[15px]">
                    <label for="valor_cd" class="inline-flex items-center w-full mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">VALOR CD</label>
                    <input type="tel" id="valor_cd" wire:model="valor_cd"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                    class=" rounded-4 border-normal border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark w-full focus:ring-primary focus:border-primary" placeholder="40000">
                    @error('valor_cd') <span class="text-danger text-md">{{ $message }}</span> @enderror
                </div>
            </div>
        @endif

         <!-- Si elige consignacion, se muestra -->
        @if($forma_pago === 'CONSIGNACION')
            <!-- Comprobamte de pago en una card -->
            <div class="bg-white dark:bg-box-dark rounded-10 shadow p-5 mb-4 border border-gray-200">
                <div class="sm:px-[40px]">
                    <label for="valor_servicio" class="inline-flex items-center w-[178px] mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">COMPROBANTE DE PAGO</label>
                    <label for="import-file" class="flex flex-col items-center justify-center w-full sm:min-h-[280px] bg-white dark:bg-box-dark mb-[30px] mx-auto p-2.5 rounded-[10px] border-2 border-dashed border-[#c6d0dc] dark:border-box-dark-up hover:border-primary dark:hover:border-primary cursor-pointer transition-all duration-300 ease-linear">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center">
                        <div class="text-[25px] text-light dark:text-subtitle-dark mb-[5px]">
                            <i class="uil uil-export"></i>
                        </div>
                        <span class="text-[15px] font-normal text-light-extra dark:text-subtitle-dark capitalize leading-[24px]">Agregar comprobante de pago</span>
                        <span class="text-[13px] font-normal text-light-extra dark:text-subtitle-dark capitalize leading-[24px]">Sube 1 archivo compatible: Imagen. El tamaño máximo es de 10 MB.</span>
                        @error('comprobante_pago') <span class="text-danger text-md">{{ $message }}</span> @enderror
                        </div>
                        <input id="import-file" type="file" class="hidden"
                        wire:model="comprobante_pago" 
                        type="file"
                        accept="image/*"
                        required>
                        <!-- PREVIEW DE IMAGEN -->
                        @if ($comprobante_pago)
                            <img src="{{ $comprobante_pago->temporaryUrl() }}"
                                alt="Previsualización"
                                class="my-3 max-h-[200px] mx-auto rounded shadow" />
                        @endif
                    </label>
                </div>
            </div>
            <div class="bg-white dark:bg-box-dark rounded-10 shadow p-5 mb-4 border border-gray-200">
                <label for="valor_servicio" class="inline-flex items-center w-[178px] mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">VALOR DEL SERVICIO</label>
                <input type="tel" id="valor_servicio" wire:model="valor_servicio"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                    class=" rounded-4 border-normal border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark w-full focus:ring-primary focus:border-primary" placeholder="3100000000" required>
                @error('valor_servicio') <span class="text-danger text-md">{{ $message }}</span> @enderror
            </div>
            <!--  Observaciones en una card -->
            <div class="bg-white dark:bg-box-dark rounded-10 shadow p-5 mb-4 border border-gray-200">
                <label for="observaciones" class="inline-flex items-center w-full mb-[10px] text-sm font-medium capitalize text-body dark:text-title-dark">OBSERVACIONES</label>
                <input type="text" id="observaciones" wire:model="observaciones"
                class=" rounded-4 border-normal border-1 text-[15px] dark:bg-box-dark-up dark:border-box-dark-up px-[20px] py-[12px] min-h-[50px] outline-none placeholder:text-[#A0A0A0] text-body dark:text-subtitle-dark w-full focus:ring-primary focus:border-primary" placeholder="Hola...">
                @error('observaciones') <span class="text-danger text-md">{{ $message }}</span> @enderror
            </div>
        @endif

        <div class="pt-4">
            <button type="submit" class="group text-[13px] border-normal font-semibold text-white dark:text-title-dark btn-outlined h-[37px] dark:border-box-dark-up sm:px-[20px] px-[15px] py-2 rounded-6 flex items-center gap-[5px] leading-[22px] hover:text-white hover:bg-primary-hbr bg-primary transition duration-300">ENVIAR</button>
        </div>
    </form>
    @push('js')
        <script>
            document.addEventListener('swal', () => {
                Livewire.on('swal', (data) => {
                    Swal.fire({
                        title: "¡Bien hecho!",
                        text: "Servicio creado correctamente!",
                        icon: "success"
                    });
                });
            });
        </script>
    @endpush
</div>
