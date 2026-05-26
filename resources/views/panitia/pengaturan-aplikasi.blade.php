<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pengaturan Aplikasi - {{ get_setting('site_name', 'SPMB') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/panitia-header.css') }}">
    
    <!-- Quill Editor Assets -->
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
    
    <style>
        .ql-toolbar.ql-snow { border: none !important; border-bottom: 1px solid #e2e8f0 !important; background: #f8fafc; font-family: inherit; }
        .ql-container.ql-snow { border: none !important; font-family: inherit !important; font-size: inherit !important; }
        .ql-editor { min-height: 150px; padding: 1rem; }
        .ql-editor p { margin-bottom: 0.5rem; }
    </style>
    
    <script>
        window.quillEditor = function(wireModel) {
            return {
                init() {
                    // Prevent multiple initializations
                    if (this.$refs.editor.classList.contains('ql-container')) {
                        return;
                    }

                    const quill = new Quill(this.$refs.editor, {
                        theme: 'snow',
                        modules: {
                            toolbar: [
                                [{ 'header': [1, 2, 3, false] }],
                                ['bold', 'italic', 'underline', 'strike'],
                                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                                ['link', 'image'],
                                ['clean']
                            ]
                        }
                    });

                    // Set initial value
                    quill.root.innerHTML = this.$wire.get(wireModel) || '';

                    // Watch for backend updates
                    this.$watch('$wire.' + wireModel, (value) => {
                        if (quill.root.innerHTML !== value) {
                            quill.root.innerHTML = value || '';
                        }
                    });

                    // Sync with Livewire on text change
                    quill.on('text-change', () => {
                        this.$wire.set(wireModel, quill.root.innerHTML);
                    });

                    // Custom image handler to upload to backend instead of base64 encoding
                    quill.getModule('toolbar').addHandler('image', () => {
                        const input = document.createElement('input');
                        input.setAttribute('type', 'file');
                        input.setAttribute('accept', 'image/*');
                        input.click();

                        input.onchange = async () => {
                            const file = input.files[0];
                            if(!file) return;
                            
                            const formData = new FormData();
                            formData.append('file', file);

                            const range = quill.getSelection(true) || {index: quill.getLength()};

                            const xhr = new XMLHttpRequest();
                            xhr.open("POST", "{{ route('editor.upload') }}", true);
                            const csrfToken = document.head.querySelector('meta[name="csrf-token"]');
                            if (csrfToken) {
                                xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken.content);
                            } else {
                                xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');
                            }
                            
                            xhr.onload = function() {
                                if (xhr.status === 200) {
                                    const response = JSON.parse(xhr.responseText);
                                    quill.insertEmbed(range.index, 'image', response.url);
                                    quill.setSelection(range.index + 1);
                                } else {
                                    alert("Gagal mengunggah gambar. Pastikan ukuran file tidak terlalu besar.");
                                }
                            };
                            xhr.send(formData);
                        };
                    });
                }
            };
        };
    </script>
    
    @livewireStyles
    
    <style>
        [x-cloak] { display: none !important; }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="antialiased bg-slate-50 font-['Plus_Jakarta_Sans'] text-slate-900 theme-{{ get_setting('app_theme', 'ocean-blue') }}">
    @include('panitia.partials.header')

    <!-- Main Content Shell -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 relative z-10">
        <div class="mb-10 text-center sm:text-left flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Pengaturan Aplikasi</h1>
                <p class="text-slate-500 font-medium mt-2">Kelola identitas aplikasi, branding, dan konfigurasi umum sistem.</p>
            </div>
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-amber-50 text-amber-700 rounded-xl text-[10px] font-black uppercase tracking-widest border border-amber-100 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                Master Administrator
            </div>
        </div>

        @livewire('panitia.pengaturan-aplikasi')

        <footer class="mt-20 text-center text-slate-400 text-[10px] font-black uppercase tracking-[0.2em]">
            &copy; {{ date('Y') }} {{ get_setting('site_name', 'SPMB') }} • Application Core Settings
        </footer>
    </main>

    @livewireScripts
</body>
</html>
