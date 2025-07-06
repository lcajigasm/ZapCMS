<section x-data="avatarUpload()" class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('admin.profile.avatar.title') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('admin.profile.avatar.description') }}
        </p>
    </header>

    {{-- Mostrar avatar actual --}}
    <div class="flex items-center space-x-6">
        <div class="shrink-0">
            <img x-bind:src="avatarPreview || '{{ $user->getAvatarUrl() }}'" 
                 alt="{{ $user->name }}"
                 class="h-20 w-20 object-cover rounded-full border-2 border-gray-300 dark:border-gray-600">
        </div>
        
        <div class="flex-1">
            <div class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                {{ __('admin.profile.avatar.requirements') }}
            </div>
            
            {{-- Botones de acción --}}
            <div class="flex space-x-3">
                <button type="button" 
                        @click="$refs.avatarInput.click()"
                        class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg class="-ml-0.5 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                    </svg>
                    {{ __('admin.profile.avatar.upload') }}
                </button>
                
                @if($user->avatar)
                <button type="button" 
                        @click="removeAvatar()"
                        class="inline-flex items-center px-3 py-2 border border-red-300 dark:border-red-600 shadow-sm text-sm leading-4 font-medium rounded-md text-red-700 dark:text-red-300 bg-white dark:bg-gray-800 hover:bg-red-50 dark:hover:bg-red-900/20 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                    <svg class="-ml-0.5 mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    {{ __('admin.profile.avatar.remove') }}
                </button>
                @endif
            </div>
        </div>
    </div>

    {{-- Formulario de subida --}}
    <form x-show="selectedFile" 
          @submit.prevent="uploadAvatar()" 
          class="mt-6 p-4 border border-gray-200 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-800/50">
        
        <div class="flex items-center space-x-4">
            <div class="shrink-0">
                <img x-show="avatarPreview" 
                     x-bind:src="avatarPreview" 
                     alt="Vista previa"
                     class="h-16 w-16 object-cover rounded-full border border-gray-300 dark:border-gray-600">
            </div>
            
            <div class="flex-1">
                <p class="text-sm font-medium text-gray-900 dark:text-gray-100" x-text="selectedFile?.name"></p>
                <p class="text-sm text-gray-500 dark:text-gray-400" x-text="formatFileSize(selectedFile?.size)"></p>
            </div>
            
            <div class="flex space-x-2">
                <button type="submit" 
                        :disabled="uploading"
                        class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg x-show="uploading" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span x-text="uploading ? 'Subiendo...' : 'Guardar imagen'"></span>
                </button>
                
                <button type="button" 
                        @click="cancelUpload()"
                        class="inline-flex items-center px-3 py-2 border border-gray-300 dark:border-gray-600 text-sm leading-4 font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Cancelar
                </button>
            </div>
        </div>
    </form>

    {{-- Input file oculto --}}
    <input x-ref="avatarInput" 
           type="file" 
           accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
           @change="handleFileSelect($event)"
           class="hidden">

    {{-- Mostrar errores --}}
    @error('avatar')
        <div class="mt-2 text-sm text-red-600 dark:text-red-400">
            {{ $message }}
        </div>
    @enderror

    {{-- Mensajes de éxito --}}
    @if (session('status') === 'avatar-updated')
        <div x-data="{ show: true }"
             x-show="show"
             x-transition
             x-init="setTimeout(() => show = false, 3000)"
             class="mt-2 text-sm text-green-600 dark:text-green-400">
            {{ session('message', __('admin.profile.avatar.updated_success')) }}
        </div>
    @endif

    @if (session('status') === 'avatar-deleted')
        <div x-data="{ show: true }"
             x-show="show"
             x-transition
             x-init="setTimeout(() => show = false, 3000)"
             class="mt-2 text-sm text-green-600 dark:text-green-400">
            {{ session('message', __('admin.profile.avatar.deleted_success')) }}
        </div>
    @endif

    {{-- Script Alpine.js --}}
    <script>
        function avatarUpload() {
            return {
                selectedFile: null,
                avatarPreview: null,
                uploading: false,

                handleFileSelect(event) {
                    const file = event.target.files[0];
                    
                    if (!file) return;

                    // Validaciones básicas en el frontend
                    if (!file.type.startsWith('image/')) {
                        alert('{{ __("admin.profile.avatar.invalid_type") }}');
                        return;
                    }

                    if (file.size > 2 * 1024 * 1024) { // 2MB
                        alert('El archivo es demasiado grande. Máximo 2MB.');
                        return;
                    }

                    this.selectedFile = file;
                    
                    // Crear preview
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.avatarPreview = e.target.result;
                    };
                    reader.readAsDataURL(file);
                },

                async uploadAvatar() {
                    if (!this.selectedFile) return;

                    this.uploading = true;
                    
                    const formData = new FormData();
                    formData.append('avatar', this.selectedFile);
                    formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

                    try {
                        const response = await fetch('{{ route("admin.profile.avatar.store") }}', {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                            }
                        });

                        if (response.ok) {
                            window.location.reload();
                        } else {
                            const errorData = await response.json();
                            alert(errorData.message || 'Error al subir la imagen');
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        alert('Error al subir la imagen');
                    } finally {
                        this.uploading = false;
                    }
                },

                cancelUpload() {
                    this.selectedFile = null;
                    this.avatarPreview = null;
                    this.$refs.avatarInput.value = '';
                },

                async removeAvatar() {
                    if (!confirm('{{ __("admin.profile.avatar.confirm_remove") }}')) {
                        return;
                    }

                    try {
                        const response = await fetch('{{ route("admin.profile.avatar.destroy") }}', {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'X-Requested-With': 'XMLHttpRequest',
                            }
                        });

                        if (response.ok) {
                            window.location.reload();
                        } else {
                            alert('Error al eliminar la imagen');
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        alert('Error al eliminar la imagen');
                    }
                },

                formatFileSize(bytes) {
                    if (!bytes) return '';
                    const k = 1024;
                    const sizes = ['Bytes', 'KB', 'MB'];
                    const i = Math.floor(Math.log(bytes) / Math.log(k));
                    return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
                }
            }
        }
    </script>
</section> 