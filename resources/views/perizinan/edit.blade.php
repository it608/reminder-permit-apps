@extends('layouts.app')

@section('title', 'Edit Perizinan')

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
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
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
        color: #f59e0b;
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
        border-color: #f59e0b;
        background: white;
        box-shadow: 0 0 0 4px rgba(245,158,11,0.1);
    }
    
    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }
    
    /* Upload Area */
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
        border-color: #f59e0b;
        background: #fffbeb;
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
    
    /* Existing Lampiran Section */
    .existing-lampiran {
        margin-bottom: 32px;
    }
    
    .existing-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
        padding-bottom: 8px;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .existing-title i {
        color: #f59e0b;
    }
    
    .lampiran-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 16px;
    }
    
    .lampiran-card {
        background: #f8fafc;
        border-radius: 14px;
        padding: 14px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid #e2e8f0;
        transition: all 0.2s;
    }
    
    .lampiran-card:hover {
        background: #f1f5f9;
        transform: translateX(4px);
    }
    
    .lampiran-info {
        display: flex;
        align-items: center;
        gap: 14px;
        flex: 1;
        min-width: 0;
    }
    
    .lampiran-info i {
        font-size: 28px;
        flex-shrink: 0;
    }
    
    .lampiran-info i.fa-image { color: #3b82f6; }
    .lampiran-info i.fa-file-pdf { color: #ef4444; }
    .lampiran-info i.fa-file-word { color: #2563eb; }
    .lampiran-info i.fa-file { color: #64748b; }
    
    .lampiran-details {
        flex: 1;
        min-width: 0;
    }
    
    .lampiran-name {
        font-size: 0.85rem;
        font-weight: 500;
        color: #1e293b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .lampiran-size {
        font-size: 0.7rem;
        color: #94a3b8;
        margin-top: 2px;
    }
    
    .btn-delete-lampiran {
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
    
    .btn-delete-lampiran:hover {
        background: #dc2626;
        color: white;
        transform: scale(1.05);
    }
    
    .btn-view-lampiran {
        background: #e0e7ff;
        color: #4338ca;
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        margin-right: 8px;
    }
    
    .btn-view-lampiran:hover {
        background: #4338ca;
        color: white;
    }
    
    .lampiran-actions {
        display: flex;
        gap: 8px;
    }
    
    /* File Preview for New Uploads */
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
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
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
        box-shadow: 0 10px 25px rgba(245,158,11,0.3);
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
        
        .lampiran-grid, .file-list {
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
            <h1><i class="fas fa-edit me-2"></i>Edit Perizinan</h1>
            <p>Edit data perizinan dan kelola lampiran dokumen</p>
        </div>
        
        <div class="form-body">
            <form action="{{ route('perizinan.update', $perizinan->id) }}" method="POST" enctype="multipart/form-data" id="perizinanForm">
                @csrf
                @method('PUT')
                
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-building"></i> Perusahaan 
                            <span class="required">*</span>
                        </label>
                        <input type="text" name="perusahaan" class="form-control" value="{{ old('perusahaan', $perizinan->perusahaan) }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-code"></i> KBLI 
                            <span class="required">*</span>
                        </label>
                        <input type="text" name="kbli" class="form-control" value="{{ old('kbli', $perizinan->kbli) }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-hashtag"></i> No Perizinan 
                            <span class="required">*</span>
                        </label>
                        <input type="text" name="no_perizinan" class="form-control" value="{{ old('no_perizinan', $perizinan->no_perizinan) }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-building-columns"></i> Instansi Penerbit 
                            <span class="required">*</span>
                        </label>
                        <input type="text" name="instansi_penerbit" class="form-control" value="{{ old('instansi_penerbit', $perizinan->instansi_penerbit) }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-calendar-alt"></i> Tanggal Perizinan 
                            <span class="required">*</span>
                        </label>
                        <input type="date" name="tgl_perizinan" class="form-control" value="{{ old('tgl_perizinan', $perizinan->tgl_perizinan) }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-calendar-check"></i> Masa Berlaku Sampai 
                            <span class="required">*</span>
                        </label>
                        <input type="date" name="masa_berlaku_sampai" class="form-control" value="{{ old('masa_berlaku_sampai', $perizinan->masa_berlaku_sampai) }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-calendar-exclamation"></i> Deadline Perpanjangan 
                            <span class="required">*</span>
                        </label>
                        <input type="date" name="deadline_perpanjangan" class="form-control" value="{{ old('deadline_perpanjangan', $perizinan->deadline_perpanjangan) }}" required>
                    </div>
                    
                    <!-- Existing Lampiran Section -->
                    @if($perizinan->lampirans && $perizinan->lampirans->count() > 0)
                    <div class="form-group form-group-full existing-lampiran">
                        <div class="existing-title">
                            <i class="fas fa-paperclip"></i>
                            <span>Lampiran Saat Ini ({{ $perizinan->lampirans->count() }} file)</span>
                        </div>
                        <div class="lampiran-grid">
                            @foreach($perizinan->lampirans as $lampiran)
                            @php
                                $ext = pathinfo($lampiran->nama_file, PATHINFO_EXTENSION);
                                $icon = 'fa-file';
                                $iconColor = '#64748b';
                                if (in_array($ext, ['jpg','jpeg','png'])) {
                                    $icon = 'fa-image';
                                    $iconColor = '#3b82f6';
                                } elseif ($ext == 'pdf') {
                                    $icon = 'fa-file-pdf';
                                    $iconColor = '#ef4444';
                                } elseif (in_array($ext, ['doc','docx'])) {
                                    $icon = 'fa-file-word';
                                    $iconColor = '#2563eb';
                                }
                                $sizeKB = round($lampiran->ukuran_file / 1024, 1);
                                $sizeLabel = $sizeKB > 1024 ? round($sizeKB / 1024, 1) . ' MB' : $sizeKB . ' KB';
                            @endphp
                            <div class="lampiran-card">
                                <div class="lampiran-info">
                                    <i class="fas {{ $icon }}" style="color: {{ $iconColor }}"></i>
                                    <div class="lampiran-details">
                                        <div class="lampiran-name">{{ $lampiran->nama_file }}</div>
                                        <div class="lampiran-size">{{ $sizeLabel }}</div>
                                    </div>
                                </div>
                                <div class="lampiran-actions">
                                    <a href="{{ Storage::url($lampiran->path_file) }}" 
                                    class="btn-view-lampiran" 
                                    target="_blank" 
                                    title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <button 
                                        type="button"
                                        class="btn-delete-lampiran"
                                        onclick="deleteLampiran('{{ route('perizinan.lampiran.delete', $lampiran->id) }}')"
                                        title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    
                    <!-- Upload New Lampiran -->
                    <div class="form-group form-group-full">
                        <label class="form-label">
                            <i class="fas fa-cloud-upload-alt"></i> Tambah Lampiran Baru
                        </label>
                        
                        <div class="upload-area" id="uploadArea">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p><strong>Klik atau drag & drop file disini</strong></p>
                            <small>Support: JPG, PNG, PDF, DOC, DOCX (Max 5MB per file)</small>
                        </div>
                        <input type="file" name="lampiran_files[]" id="fileInput" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" style="display: none;">
                        
                        <!-- Preview List for New Files -->
                        <div id="fileList" class="file-list"></div>
                    </div>
                    
                    <div class="form-group form-group-full">
                        <label class="form-label">
                            <i class="fas fa-info-circle"></i> Keterangan
                        </label>
                        <textarea name="keterangan" class="form-control" rows="4" placeholder="Keterangan tambahan (opsional)">{{ old('keterangan', $perizinan->keterangan) }}</textarea>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-submit" id="submitBtn">
                        <i class="fas fa-save"></i> Update Perizinan
                    </button>
                    <a href="{{ route('perizinan.index') }}" class="btn-cancel">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<form id="deleteLampiranForm" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

<script>
    // Upload multiple files
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('fileInput');
    const fileList = document.getElementById('fileList');
    let selectedFiles = [];
    
    // Buat function global
    window.removeFile = function(index) {
        console.log('Removing file at index:', index);
        selectedFiles.splice(index, 1);
        updateFileList();
        updateFileInput();
    };
    
    if (uploadArea) {
        uploadArea.addEventListener('click', () => fileInput.click());
        
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.style.borderColor = '#f59e0b';
            uploadArea.style.background = '#fffbeb';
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
    }
    
    if (fileInput) {
        fileInput.addEventListener('change', (e) => {
            const files = Array.from(e.target.files);
            addFiles(files);
        });
    }
    
    function addFiles(newFiles) {
        const validTypes = ['image/jpeg', 'image/png', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        const maxSize = 5 * 1024 * 1024; // 5MB
        
        newFiles.forEach(file => {
            if (!validTypes.includes(file.type)) {
                alert(`File ${file.name} tidak didukung`);
                return;
            }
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
            
            let icon = 'fa-file';
            let iconColor = '#64748b';
            if (file.type.includes('image')) {
                icon = 'fa-image';
                iconColor = '#3b82f6';
            } else if (file.type.includes('pdf')) {
                icon = 'fa-file-pdf';
                iconColor = '#ef4444';
            } else if (file.type.includes('word')) {
                icon = 'fa-file-word';
                iconColor = '#2563eb';
            }
            
            const sizeKB = (file.size / 1024).toFixed(1);
            const sizeLabel = sizeKB > 1024 ? (sizeKB / 1024).toFixed(1) + ' MB' : sizeKB + ' KB';
            
            filePreview.innerHTML = `
                <div class="file-info">
                    <i class="fas ${icon}" style="color: ${iconColor}"></i>
                    <div class="file-details">
                        <div class="file-name">${escapeHtml(file.name)}</div>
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
    
    function updateFileInput() {
        if (!fileInput) return;
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => dataTransfer.items.add(file));
        fileInput.files = dataTransfer.files;
    }
    
    // Helper function untuk escape HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    // Tambahkan event listener untuk form submit debugging
    const form = document.getElementById('perizinanForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            console.log('Form submitted!');
            console.log('Selected files count:', selectedFiles.length);
            // Jangan prevent default, biarkan form submit normal
        });
    }

    function deleteLampiran(url) {
        if(confirm('Yakin hapus lampiran ini?')) {
            const form = document.getElementById('deleteLampiranForm');
            form.action = url;
            form.submit();
        }
    }
</script>
@endsection