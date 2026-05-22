@extends('layouts.app')

@section('title', 'Tambah Perizinan')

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
        margin-bottom: 20px;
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
            <h1><i class="fas fa-plus-circle me-2"></i>Tambah Perizinan</h1>
            <p>Isi formulir berikut untuk menambahkan data perizinan baru</p>
        </div>
        
        <div class="form-body">
            <form action="{{ route('perizinan.store') }}" method="POST" enctype="multipart/form-data" id="perizinanForm">
                @csrf
                
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-building"></i> Perusahaan 
                            <span class="required">*</span>
                        </label>
                        <select id="companySelect" class="form-control" name="perusahaan" style="width: 100%;">
                            <option value="">Pilih Perusahaan</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}" data-kbli='@json($company->kblis->pluck('kbli')->toArray())'>
                                    {{ $company->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-code"></i> KBLI 
                            <span class="required">*</span>
                        </label>
                        <select id="kbliSelect" class="form-control" name="kbli" style="width: 100%;">
                            <option value="">Pilih KBLI</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-hashtag"></i> Nama Perizinan 
                            <span class="required">*</span>
                        </label>
                        <input type="text" name="nama_perizinan" class="form-control" placeholder="Nama Perizinan" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-hashtag"></i> No Perizinan 
                            <span class="required">*</span>
                        </label>
                        <input type="text" name="no_perizinan" class="form-control" placeholder="Nomor izin" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-building-columns"></i> Instansi Penerbit 
                            <span class="required">*</span>
                        </label>
                        <input type="text" name="instansi_penerbit" class="form-control" placeholder="Instansi penerbit" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-calendar-alt"></i> Tanggal Perizinan 
                            <span class="required">*</span>
                        </label>
                        <input type="date" name="tgl_perizinan" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-calendar-check"></i> Masa Berlaku Sampai 
                            <span class="required">*</span>
                        </label>
                        <input type="date" name="masa_berlaku_sampai" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-calendar-exclamation"></i> Deadline Perpanjangan 
                            <span class="required">*</span>
                        </label>
                        <input type="date" name="deadline_perpanjangan" class="form-control" readonly style="background-color: #f8f9fa; cursor: not-allowed;" required>
                        <small class="text-info">
                            <i class="fas fa-info-circle"></i> Deadline dihitung otomatis 90 hari sebelum masa berlaku habis
                        </small>
                    </div>
                    
                    <div class="form-group form-group-full">
                        <label class="form-label">
                            <i class="fas fa-paperclip"></i> Lampiran (Upload banyak file)
                        </label>
                        
                        <!-- Drop Zone Upload -->
                        <div class="upload-area" id="uploadArea">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p><strong>Klik atau drag & drop file disini</strong></p>
                            <small>Support: JPG, PNG, PDF, DOC, DOCX (Max 5MB per file)</small>
                        </div>
                        <input type="file" name="lampiran_files[]" id="fileInput" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" style="display: none;">
                        
                        <!-- Preview List -->
                        <div id="fileList" class="file-list"></div>
                    </div>
                    
                    <div class="form-group form-group-full">
                        <label class="form-label">
                            <i class="fas fa-info-circle"></i> Keterangan
                        </label>
                        <textarea name="keterangan" class="form-control" rows="4" placeholder="Keterangan tambahan (opsional)"></textarea>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-submit" id="submitBtn">
                        <i class="fas fa-save"></i> Simpan Perizinan
                    </button>
                    <a href="{{ route('perizinan.index') }}" class="btn-cancel">
                        <i class="fas fa-arrow-left"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    
    // Upload multiple files
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('fileInput');
    const fileList = document.getElementById('fileList');
    let selectedFiles = [];
    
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

    document.addEventListener('DOMContentLoaded', function () {
        const companySelect = document.getElementById('companySelect');
        const kbliSelect = document.getElementById('kbliSelect');

        // Inisialisasi Select2
        if (typeof $ !== 'undefined') {
            $('#companySelect').select2({
                placeholder: 'Pilih Perusahaan',
                width: '100%'
            });

            $('#kbliSelect').select2({
                placeholder: 'Pilih KBLI',
                width: '100%'
            });
        }

        // Event change untuk company
        companySelect.addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            
            // Debug: cek data yang diterima
            console.log('Selected option:', selectedOption);
            console.log('Dataset kbli:', selectedOption?.dataset?.kbli);
            
            // Ambil data KBLI dari dataset
            let kblis = [];
            if (selectedOption && selectedOption.dataset.kbli) {
                try {
                    // Jika data sudah berupa array
                    if (Array.isArray(selectedOption.dataset.kbli)) {
                        kblis = selectedOption.dataset.kbli;
                    } else {
                        // Parse JSON string
                        kblis = JSON.parse(selectedOption.dataset.kbli);
                    }
                    console.log('KBLI parsed:', kblis);
                } catch(e) {
                    console.error('Error parsing KBLI:', e);
                    kblis = [];
                }
            }

            // Reset select KBLI
            kbliSelect.innerHTML = '<option value="">Pilih KBLI</option>';
            
            // Tambahkan opsi KBLI
            if (kblis && kblis.length > 0) {
                kblis.forEach(function(kbli) {
                    if (kbli) { // Pastikan tidak null/undefined
                        let option = document.createElement('option');
                        option.value = kbli;
                        option.textContent = kbli;
                        kbliSelect.appendChild(option);
                    }
                });
            }

            // Refresh Select2
            if (typeof $ !== 'undefined') {
                $('#kbliSelect').trigger('change');
                // Atau jika tidak berhasil, destroy dan reinit
                $('#kbliSelect').select2('destroy');
                $('#kbliSelect').select2({
                    placeholder: 'Pilih KBLI',
                    width: '100%'
                });
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        // Inisialisasi Select2 untuk styling yang lebih baik
        $('#companySelect').select2({
            placeholder: 'Pilih Perusahaan',
            width: '100%'
        });

        $('#kbliSelect').select2({
            placeholder: 'Pilih KBLI',
            width: '100%'
        });

        // Event ketika perusahaan berubah
        $('#companySelect').on('change', function() {
            var selectedOption = $(this).find('option:selected');
            var kblis = [];
            
            try {
                // Ambil data KBLI dari attribute data-kbli
                var kbliData = selectedOption.data('kbli');
                if (kbliData) {
                    kblis = typeof kbliData === 'string' ? JSON.parse(kbliData) : kbliData;
                }
            } catch(e) {
                console.error('Error parsing KBLI:', e);
                kblis = [];
            }
            
            // Reset KBLI select
            $('#kbliSelect').empty().append('<option value="">Pilih KBLI</option>');
            
            // Tambahkan opsi KBLI
            if (kblis.length > 0) {
                $.each(kblis, function(index, kbli) {
                    $('#kbliSelect').append('<option value="' + kbli + '">' + kbli + '</option>');
                });
            }
            
            // Refresh Select2
            $('#kbliSelect').trigger('change');
        });
    });
    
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
                <button class="remove-file" onclick="removeFile(${index})">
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
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => dataTransfer.items.add(file));
        fileInput.files = dataTransfer.files;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const tglPerizinan = document.querySelector('input[name="tgl_perizinan"]');
        const masaBerlakuSampai = document.querySelector('input[name="masa_berlaku_sampai"]');
        const deadlinePerpanjangan = document.querySelector('input[name="deadline_perpanjangan"]');
        
        // Fungsi untuk menghitung deadline perpanjangan (90 hari sebelum masa berlaku habis)
        function hitungDeadlinePerpanjangan() {
            // Ambil nilai masa berlaku sampai
            const masaBerlakuValue = masaBerlakuSampai.value;
            
            if (masaBerlakuValue) {
                // Konversi ke Date object
                const tanggalBerlaku = new Date(masaBerlakuValue);
                
                // Hitung 90 hari sebelum masa berlaku habis
                const deadline = new Date(tanggalBerlaku);
                deadline.setDate(tanggalBerlaku.getDate() - 90);
                
                // Format tanggal ke YYYY-MM-DD untuk input date
                const tahun = deadline.getFullYear();
                const bulan = String(deadline.getMonth() + 1).padStart(2, '0');
                const tanggal = String(deadline.getDate()).padStart(2, '0');
                
                // Set nilai deadline perpanjangan
                deadlinePerpanjangan.value = `${tahun}-${bulan}-${tanggal}`;
                
                // Optional: Tampilkan notifikasi jika deadline sudah lewat
                const hariIni = new Date();
                hariIni.setHours(0, 0, 0, 0);
                
                if (deadline < hariIni) {
                    deadlinePerpanjangan.style.borderColor = 'red';
                    deadlinePerpanjangan.style.backgroundColor = '#fff3f3';
                    
                    // Tampilkan pesan warning
                    let warningMsg = document.getElementById('deadlineWarning');
                    if (!warningMsg) {
                        warningMsg = document.createElement('small');
                        warningMsg.id = 'deadlineWarning';
                        warningMsg.style.color = 'red';
                        warningMsg.style.display = 'block';
                        warningMsg.style.marginTop = '5px';
                        deadlinePerpanjangan.parentNode.appendChild(warningMsg);
                    }
                    warningMsg.innerHTML = '⚠️ Deadline perpanjangan sudah lewat!';
                } else {
                    deadlinePerpanjangan.style.borderColor = '';
                    deadlinePerpanjangan.style.backgroundColor = '';
                    const warningMsg = document.getElementById('deadlineWarning');
                    if (warningMsg) warningMsg.remove();
                }
            } else {
                // Kosongkan deadline jika masa berlaku belum diisi
                deadlinePerpanjangan.value = '';
            }
        }
        
        // Event listener ketika masa berlaku sampai berubah
        masaBerlakuSampai.addEventListener('change', hitungDeadlinePerpanjangan);
        masaBerlakuSampai.addEventListener('input', hitungDeadlinePerpanjangan);
        
        // Optional: Hitung juga ketika tgl perizinan berubah (untuk validasi)
        tglPerizinan.addEventListener('change', function() {
            if (tglPerizinan.value && masaBerlakuSampai.value) {
                const tglMulai = new Date(tglPerizinan.value);
                const tglBerlaku = new Date(masaBerlakuSampai.value);
                
                if (tglBerlaku <= tglMulai) {
                    alert('Masa berlaku sampai harus lebih besar dari tanggal perizinan!');
                    masaBerlakuSampai.value = '';
                    hitungDeadlinePerpanjangan();
                }
            }
        });
    });
</script>
@endsection