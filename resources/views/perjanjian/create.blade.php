@extends('layouts.app')

@section('title', 'Tambah Perjanjian')

@section('content')
<style>
    .form-container {
        max-width: 100%;
        margin: -20px -20px 0 -20px;
    }
    
    .form-card {
        background: white;
        border-radius: 0;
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
        color: #10b981;
    }
    
    .required {
        color: #ef4444;
        font-size: 0.7rem;
    }
    
    .form-control {
        width: 100%;
        padding: 14px 18px;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        font-size: 0.95rem;
        transition: all 0.2s;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16,185,129,0.1);
    }
    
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
        border-color: #10b981;
        background: #ecfdf5;
    }
    
    .file-list {
        margin-top: 20px;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 12px;
    }
    
    .file-preview {
        background: #f8fafc;
        border-radius: 12px;
        padding: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .form-actions {
        display: flex;
        gap: 20px;
        margin-top: 48px;
        padding-top: 32px;
        border-top: 1.5px solid #e2e8f0;
    }
    
    .btn-submit {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 16px 36px;
        border-radius: 16px;
        font-size: 1rem;
        font-weight: 600;
        border: none;
        cursor: pointer;
    }
    
    .btn-cancel {
        background: #f1f5f9;
        color: #64748b;
        padding: 16px 36px;
        border-radius: 16px;
        font-size: 1rem;
        font-weight: 600;
        text-decoration: none;
    }
    
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        .form-actions {
            flex-direction: column;
        }
    }
</style>

<div class="form-container">
    <div class="form-card">
        <div class="form-header">
            <h1><i class="fas fa-plus-circle me-2"></i>Tambah Perjanjian</h1>
            <p>Isi formulir berikut untuk menambahkan data perjanjian baru</p>
        </div>
        
        <div class="form-body">
            <form action="{{ route('perjanjian.store') }}" method="POST" enctype="multipart/form-data" id="perjanjianForm">
                @csrf
                
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-user"></i> Pihak Pertama <span class="required">*</span></label>
                        <input type="text" name="pihak_pertama" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-user-friends"></i> Pihak Kedua <span class="required">*</span></label>
                        <input type="text" name="pihak_kedua" class="form-control" required>
                    </div>
                    
                    <div class="form-group form-group-full">
                        <label class="form-label"><i class="fas fa-file-alt"></i> Obyek Perjanjian <span class="required">*</span></label>
                        <textarea name="obyek_perjanjian" class="form-control" rows="3" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-calendar-alt"></i> Tanggal Perjanjian <span class="required">*</span></label>
                        <input type="date" name="tgl_perjanjian" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-hourglass-half"></i> Jangka Waktu <span class="required">*</span></label>
                        <input type="text" name="jangka_waktu" class="form-control" placeholder="Contoh: 1 tahun" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-calendar-exclamation"></i> Deadline Perpanjangan <span class="required">*</span></label>
                        <input type="date" name="deadline_perpanjangan" class="form-control" required>
                    </div>
                    
                    <div class="form-group form-group-full">
                        <label class="form-label"><i class="fas fa-paperclip"></i> Lampiran (Upload banyak file)</label>
                        
                        <div class="upload-area" id="uploadArea">
                            <i class="fas fa-cloud-upload-alt" style="font-size: 48px; color: #94a3b8;"></i>
                            <p><strong>Klik atau drag & drop file disini</strong></p>
                            <small>Support: JPG, PNG, PDF, DOC, DOCX (Max 5MB per file)</small>
                        </div>
                        <input type="file" name="lampiran_files[]" id="fileInput" multiple style="display: none;" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                        
                        <div id="fileList" class="file-list"></div>
                    </div>
                    
                    <div class="form-group form-group-full">
                        <label class="form-label"><i class="fas fa-info-circle"></i> Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Keterangan tambahan (opsional)"></textarea>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Simpan Perjanjian</button>
                    <a href="{{ route('perjanjian.index') }}" class="btn-cancel"><i class="fas fa-arrow-left"></i> Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('fileInput');
    const fileList = document.getElementById('fileList');
    let selectedFiles = [];
    
    uploadArea.addEventListener('click', () => fileInput.click());
    
    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.style.borderColor = '#10b981';
        uploadArea.style.background = '#ecfdf5';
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
    
    function addFiles(newFiles) {
        const validTypes = ['image/jpeg', 'image/png', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        const maxSize = 5 * 1024 * 1024;
        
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
        fileList.innerHTML = '';
        selectedFiles.forEach((file, index) => {
            const size = (file.size / 1024).toFixed(1);
            const icon = file.type.includes('image') ? 'fa-image' : (file.type.includes('pdf') ? 'fa-file-pdf' : 'fa-file');
            const preview = document.createElement('div');
            preview.className = 'file-preview';
            preview.innerHTML = `
                <div style="display:flex; align-items:center; gap:10px;">
                    <i class="fas ${icon}"></i>
                    <div><div>${file.name}</div><small>${size} KB</small></div>
                </div>
                <button type="button" onclick="removeFile(${index})" style="background:#fee2e2; border:none; padding:5px 10px; border-radius:8px; cursor:pointer;">Hapus</button>
            `;
            fileList.appendChild(preview);
        });
    }
    
    function removeFile(index) {
        selectedFiles.splice(index, 1);
        updateFileList();
        updateFileInput();
    }
    
    function updateFileInput() {
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => dataTransfer.items.add(file));
        fileInput.files = dataTransfer.files;
    }
</script>
@endsection
