@extends('layouts.app')

@section('title', 'Tambah Pelaporan')

@section('content')
<style>
    /* Full Width Layout */
    .form-full {
        max-width: 100%;
        padding: 0;
        margin: -20px -20px 0 -20px;
    }
    
    .form-card {
        background: white;
        border-radius: 0;
        box-shadow: none;
        overflow: hidden;
    }
    
    .form-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 32px 40px;
        color: white;
    }
    
    .form-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .form-header p {
        font-size: 1rem;
        opacity: 0.92;
        margin-bottom: 0;
    }
    
    .form-body {
        padding: 40px;
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 28px;
    }
    
    .form-group {
        margin-bottom: 0;
    }
    
    .form-group-full {
        grid-column: 1 / -1;
    }
    
    .form-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .form-label i {
        color: #667eea;
        font-size: 1rem;
        width: 20px;
    }
    
    .required {
        color: #ef4444;
        font-size: 0.7rem;
        margin-left: 4px;
    }
    
    .form-control {
        width: 100%;
        padding: 14px 18px;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        font-size: 0.95rem;
        transition: all 0.2s;
        background: #fafbfc;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 4px rgba(102,126,234,0.1);
    }
    
    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }
    
    /* Upload Area Full Width */
    .upload-area {
        border: 2px dashed #cbd5e1;
        border-radius: 20px;
        padding: 40px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        background: #fafbfc;
    }
    
    .upload-area:hover {
        border-color: #667eea;
        background: #f5f3ff;
        transform: scale(1.01);
    }
    
    .upload-area i {
        font-size: 56px;
        color: #94a3b8;
        margin-bottom: 16px;
    }
    
    .upload-area p {
        margin-bottom: 8px;
        font-size: 1rem;
        color: #475569;
    }
    
    .upload-area small {
        color: #94a3b8;
        font-size: 0.8rem;
    }
    
    /* File Preview Grid */
    .file-list {
        margin-top: 24px;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 16px;
    }
    
    .file-preview {
        background: #f8fafc;
        border-radius: 14px;
        padding: 14px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid #e2e8f0;
        transition: all 0.2s;
    }
    
    .file-preview:hover {
        background: #f1f5f9;
        transform: translateX(4px);
    }
    
    .file-info {
        display: flex;
        align-items: center;
        gap: 14px;
        flex: 1;
        min-width: 0;
    }
    
    .file-info i {
        font-size: 28px;
        flex-shrink: 0;
    }
    
    .file-info i.fa-image { color: #3b82f6; }
    .file-info i.fa-file-pdf { color: #ef4444; }
    .file-info i.fa-file-word { color: #2563eb; }
    .file-info i.fa-file { color: #64748b; }
    
    .file-details {
        flex: 1;
        min-width: 0;
    }
    
    .file-name {
        font-size: 0.85rem;
        font-weight: 500;
        color: #1e293b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .file-size {
        font-size: 0.7rem;
        color: #94a3b8;
        margin-top: 2px;
    }
    
    .remove-file {
        background: #fee2e2;
        color: #dc2626;
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .remove-file:hover {
        background: #dc2626;
        color: white;
        transform: scale(1.05);
    }
    
    /* Form Actions */
    .form-actions {
        display: flex;
        gap: 20px;
        margin-top: 48px;
        padding-top: 32px;
        border-top: 1.5px solid #e2e8f0;
    }
    
    .btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 16px 36px;
        border-radius: 16px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(102,126,234,0.3);
    }
    
    .btn-cancel {
        background: #f1f5f9;
        color: #64748b;
        border: none;
        padding: 16px 36px;
        border-radius: 16px;
        font-size: 1rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }
    
    .btn-cancel:hover {
        background: #e2e8f0;
        color: #475569;
        transform: translateY(-2px);
    }
    
    /* Readonly fields */
    .form-control[readonly] {
        background: #f1f5f9;
        cursor: not-allowed;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .form-header {
            padding: 24px 28px;
        }
        
        .form-header h1 {
            font-size: 1.4rem;
        }
        
        .form-header p {
            font-size: 0.85rem;
        }
        
        .form-body {
            padding: 24px;
        }
        
        .form-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .file-list {
            grid-template-columns: 1fr;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn-submit, .btn-cancel {
            justify-content: center;
        }
        
        .upload-area {
            padding: 30px 20px;
        }
        
        .upload-area i {
            font-size: 40px;
        }
    }
    
    @media (min-width: 1400px) {
        .form-body {
            max-width: 1400px;
        }
        
        .form-grid {
            gap: 32px;
        }
        
        .form-control {
            padding: 16px 20px;
            font-size: 1rem;
        }
    }
</style>

<div class="form-full">
    <div class="form-card">
        <div class="form-header">
            <h1><i class="fas fa-file-alt me-2"></i>Tambah {{ $jenisLaporan->nama_laporan }}</h1>
            <p>Isi formulir berikut untuk menambahkan data pelaporan baru</p>
        </div>
        
        <div class="form-body">
            <form action="{{ route('pelaporan.store') }}" method="POST" enctype="multipart/form-data" id="pelaporanForm">
                @csrf
                
                <input type="hidden" name="perusahaan_id" value="{{ $perusahaan->id }}">
                <input type="hidden" name="jenis_laporan_id" value="{{ $jenisLaporan->id }}">
                
                <div class="form-grid">
                    {{-- KBLI --}}
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-code"></i> KBLI
                        </label>
                        <input type="text" class="form-control" value="{{ $perusahaan->kbli }}" readonly>
                        <input type="hidden" name="kbli" value="{{ $perusahaan->kbli }}">
                        <small class="text-muted" style="font-size: 0.7rem; margin-top: 5px; display: block;">Contoh: {{ $perusahaan->kbli }}</small>
                    </div>
                    
                    {{-- Perusahaan --}}
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-building"></i> Perusahaan
                        </label>
                        <input type="text" class="form-control" value="{{ $perusahaan->nama_perusahaan }}" readonly>
                    </div>
                    
                    {{-- Jenis Laporan --}}
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-tag"></i> Jenis Laporan
                            <span class="required">*</span>
                        </label>
                        <input type="text" class="form-control" value="{{ $jenisLaporan->nama_laporan }}" readonly>
                    </div>
                    
                    {{-- Dynamic Fields dari Jenis Laporan --}}
                    @foreach($jenisLaporan->form_fields as $field)
                        @if($field['name'] == 'periode_pelaporan')
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-calendar"></i>
                                    {{ $field['label'] }}

                                    @if($field['required'])
                                        <span class="required">*</span>
                                    @endif
                                </label>
                                <select name="{{ $field['name'] }}"
                                        class="form-control"
                                        required>

                                    <option value="">-- Pilih Periode --</option>

                                    {{-- TRIWULAN --}}
                                    @if($jenisLaporan->frekuensi == 'triwulan')

                                        <option value="TW 1" {{ ($selectedPeriode ?? null) == 'TW 1' ? 'selected' : '' }}>TW 1</option>
                                        <option value="TW 2" {{ ($selectedPeriode ?? null) == 'TW 2' ? 'selected' : '' }}>TW 2</option>
                                        <option value="TW 3" {{ ($selectedPeriode ?? null) == 'TW 3' ? 'selected' : '' }}>TW 3</option>
                                        <option value="TW 4" {{ ($selectedPeriode ?? null) == 'TW 4' ? 'selected' : '' }}>TW 4</option>

                                    {{-- SEMESTER --}}
                                    @elseif($jenisLaporan->frekuensi == 'semester')

                                        <option value="Semester 1" {{ ($selectedPeriode ?? null) == 'Semester 1' ? 'selected' : '' }}>Semester 1</option>
                                        <option value="Semester 2" {{ ($selectedPeriode ?? null) == 'Semester 2' ? 'selected' : '' }}>Semester 2</option>

                                    {{-- BULANAN --}}
                                    @elseif($jenisLaporan->frekuensi == 'bulanan')

                                        <option value="Januari" {{ ($selectedPeriode ?? null) == 'Januari' ? 'selected' : '' }}>Januari</option>
                                        <option value="Februari" {{ ($selectedPeriode ?? null) == 'Februari' ? 'selected' : '' }}>Februari</option>
                                        <option value="Maret" {{ ($selectedPeriode ?? null) == 'Maret' ? 'selected' : '' }}>Maret</option>
                                        <option value="April" {{ ($selectedPeriode ?? null) == 'April' ? 'selected' : '' }}>April</option>
                                        <option value="Mei" {{ ($selectedPeriode ?? null) == 'Mei' ? 'selected' : '' }}>Mei</option>
                                        <option value="Juni" {{ ($selectedPeriode ?? null) == 'Juni' ? 'selected' : '' }}>Juni</option>
                                        <option value="Juli" {{ ($selectedPeriode ?? null) == 'Juli' ? 'selected' : '' }}>Juli</option>
                                        <option value="Agustus" {{ ($selectedPeriode ?? null) == 'Agustus' ? 'selected' : '' }}>Agustus</option>
                                        <option value="September" {{ ($selectedPeriode ?? null) == 'September' ? 'selected' : '' }}>September</option>
                                        <option value="Oktober" {{ ($selectedPeriode ?? null) == 'Oktober' ? 'selected' : '' }}>Oktober</option>
                                        <option value="November" {{ ($selectedPeriode ?? null) == 'November' ? 'selected' : '' }}>November</option>
                                        <option value="Desember" {{ ($selectedPeriode ?? null) == 'Desember' ? 'selected' : '' }}>Desember</option>

                                    {{-- TAHUNAN --}}
                                    @elseif($jenisLaporan->frekuensi == 'tahunan')

                                        <option value="2025" {{ ($selectedPeriode ?? date('Y')) == '2025' ? 'selected' : '' }}>
                                            Tahun 2025
                                        </option>
                                        <option value="2026" {{ ($selectedPeriode ?? date('Y')) == '2026' ? 'selected' : '' }}>
                                            Tahun 2026
                                        </option>

                                    @endif
                                </select>
                            </div>
                        @elseif($field['type'] == 'text')
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-pen-alt"></i> {{ $field['label'] }}
                                    @if($field['required']) <span class="required">*</span> @endif
                                </label>
                                <input type="text" 
                                       name="{{ $field['name'] }}" 
                                       class="form-control" 
                                       placeholder="Masukkan {{ strtolower($field['label']) }}"
                                       {{ $field['required'] ? 'required' : '' }}>
                            </div>
                            
                        @elseif($field['type'] == 'date')
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-calendar-alt"></i> {{ $field['label'] }}
                                    @if($field['required']) <span class="required">*</span> @endif
                                </label>
                                <input type="date" 
                                       name="{{ $field['name'] }}" 
                                       class="form-control"
                                       {{ $field['required'] ? 'required' : '' }}>
                            </div>
                            
                        @elseif($field['type'] == 'file')
                            <div class="form-group form-group-full">
                                <label class="form-label">
                                    <i class="fas fa-paperclip"></i> {{ $field['label'] }}
                                    @if($field['required']) <span class="required">*</span> @endif
                                </label>
                                
                                <div class="upload-area" id="uploadArea">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <p><strong>Klik atau drag & drop file disini</strong></p>
                                    <small>Upload file pendukung</small>
                                </div>
                                <input type="file" 
                                       name="{{ $field['name'] }}" 
                                       id="fileInput" 
                                       style="display: none;"
                                       {{ $field['required'] ? 'required' : '' }}>
                                
                                <div id="fileList" class="file-list"></div>
                            </div>
                            
                        @elseif($field['type'] == 'textarea')
                            <div class="form-group form-group-full">
                                <label class="form-label">
                                    <i class="fas fa-info-circle"></i> {{ $field['label'] }}
                                </label>
                                <textarea name="{{ $field['name'] }}" 
                                          class="form-control" 
                                          rows="4" 
                                          placeholder="Masukkan keterangan tambahan"></textarea>
                            </div>
                            
                        @elseif($field['type'] == 'select')
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-list"></i> {{ $field['label'] }}
                                    @if($field['required']) <span class="required">*</span> @endif
                                </label>
                                <select name="{{ $field['name'] }}" class="form-control" {{ $field['required'] ? 'required' : '' }}>
                                    <option value="">-- Pilih {{ strtolower($field['label']) }} --</option>
                                    @foreach($field['options'] as $option)
                                        <option value="{{ $option }}">{{ $option }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                    @endforeach
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-submit" id="submitBtn">
                        <i class="fas fa-save"></i> Simpan Pelaporan
                    </button>
                    <a href="{{ url()->previous() }}" class="btn-cancel">
                        <i class="fas fa-arrow-left"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Upload file functionality
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('fileInput');
    const fileList = document.getElementById('fileList');
    let selectedFiles = [];
    
    if (uploadArea) {
        uploadArea.addEventListener('click', () => fileInput.click());
        
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.style.borderColor = '#667eea';
            uploadArea.style.background = '#f5f3ff';
        });
        
        uploadArea.addEventListener('dragleave', () => {
            uploadArea.style.borderColor = '#cbd5e1';
            uploadArea.style.background = '#fafbfc';
        });
        
        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.style.borderColor = '#cbd5e1';
            uploadArea.style.background = '#fafbfc';
            
            const files = Array.from(e.dataTransfer.files);
            addFiles(files);
        });
        
        fileInput.addEventListener('change', (e) => {
            const files = Array.from(e.target.files);
            addFiles(files);
        });
    }
    
    function addFiles(newFiles) {
        const maxSize = 5 * 1024 * 1024; // 5MB
        
        newFiles.forEach(file => {
            if (file.size > maxSize) {
                alert(`File ${file.name} melebihi 5MB`);
                return;
            }
            
            if (!selectedFiles.some(f => f.name === file.name && f.size === file.size)) {
                selectedFiles.push(file);
            }
        });
        
        updateFileList();
        updateFileInput();
    }
    
    function updateFileList() {
        if (!fileList) return;
        fileList.innerHTML = '';
        
        selectedFiles.forEach((file, index) => {
            const filePreview = document.createElement('div');
            filePreview.className = 'file-preview';
            
            let icon = '';
            let iconColor = '';
            if (file.type.includes('image')) {
                icon = 'fa-image';
                iconColor = '#3b82f6';
            } else if (file.type.includes('pdf')) {
                icon = 'fa-file-pdf';
                iconColor = '#ef4444';
            } else if (file.type.includes('word')) {
                icon = 'fa-file-word';
                iconColor = '#2563eb';
            } else {
                icon = 'fa-file';
                iconColor = '#64748b';
            }
            
            const sizeKB = (file.size / 1024).toFixed(1);
            const sizeLabel = sizeKB > 1024 ? (sizeKB / 1024).toFixed(1) + ' MB' : sizeKB + ' KB';
            
            filePreview.innerHTML = `
                <div class="file-info">
                    <i class="fas ${icon}" style="color: ${iconColor}"></i>
                    <div class="file-details">
                        <div class="file-name">${file.name}</div>
                        <div class="file-size">${sizeLabel}</div>
                    </div>
                </div>
                <button type="button" class="remove-file" onclick="removeFile(${index})">
                    <i class="fas fa-trash-alt"></i>
                </button>
            `;
            
            fileList.appendChild(filePreview);
        });
    }
    
    function removeFile(index) {
        selectedFiles.splice(index, 1);
        updateFileList();
        updateFileInput();
    }
    
    function updateFileInput() {
        if (!fileInput) return;
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => dataTransfer.items.add(file));
        fileInput.files = dataTransfer.files;
    }
</script>
@endsection
