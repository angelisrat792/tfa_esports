// Image upload component
class ImageUpload {
    constructor(containerId, options = {}) {
        this.container = document.getElementById(containerId);
        this.options = {
            type: 'profile',
            targetId: '',
            maxSize: 5 * 1024 * 1024, // 5MB
            allowedTypes: ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
            preview: true,
            multiple: false,
            ...options
        };
        
        this.init();
    }
    
    init() {
        this.createUploadArea();
        this.bindEvents();
    }
    
    createUploadArea() {
        this.container.innerHTML = `
            <div class="image-upload-area border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-6 text-center hover:border-primary-500 transition-colors cursor-pointer">
                <div class="upload-content">
                    <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600 dark:text-gray-300 mb-2">Click to upload or drag and drop</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">PNG, JPG, GIF, WebP up to 5MB</p>
                </div>
                <div class="upload-progress hidden">
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                        <div class="bg-primary-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-300 mt-2">Uploading...</p>
                </div>
                <div class="upload-preview hidden">
                    <img class="mx-auto max-w-full max-h-48 rounded-lg" alt="Preview">
                    <button type="button" class="mt-2 text-red-600 hover:text-red-700 text-sm">Remove</button>
                </div>
                <input type="file" class="hidden" accept="image/*">
            </div>
        `;
        
        this.uploadArea = this.container.querySelector('.image-upload-area');
        this.uploadContent = this.container.querySelector('.upload-content');
        this.uploadProgress = this.container.querySelector('.upload-progress');
        this.uploadPreview = this.container.querySelector('.upload-preview');
        this.fileInput = this.container.querySelector('input[type="file"]');
        this.previewImg = this.container.querySelector('.upload-preview img');
        this.removeBtn = this.container.querySelector('.upload-preview button');
    }
    
    bindEvents() {
        // Click to upload
        this.uploadArea.addEventListener('click', () => {
            this.fileInput.click();
        });
        
        // File selection
        this.fileInput.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                this.handleFileSelect(e.target.files[0]);
            }
        });
        
        // Drag and drop
        this.uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            this.uploadArea.classList.add('border-primary-500', 'bg-primary-50', 'dark:bg-primary-900/20');
        });
        
        this.uploadArea.addEventListener('dragleave', (e) => {
            e.preventDefault();
            this.uploadArea.classList.remove('border-primary-500', 'bg-primary-50', 'dark:bg-primary-900/20');
        });
        
        this.uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            this.uploadArea.classList.remove('border-primary-500', 'bg-primary-50', 'dark:bg-primary-900/20');
            
            if (e.dataTransfer.files.length > 0) {
                this.handleFileSelect(e.dataTransfer.files[0]);
            }
        });
        
        // Remove image
        this.removeBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            this.removeImage();
        });
    }
    
    handleFileSelect(file) {
        // Validate file
        if (!this.validateFile(file)) {
            return;
        }
        
        // Show preview
        if (this.options.preview) {
            this.showPreview(file);
        }
        
        // Upload file
        this.uploadFile(file);
    }
    
    validateFile(file) {
        // Check file size
        if (file.size > this.options.maxSize) {
            this.showError(`File too large. Maximum size is ${this.formatFileSize(this.options.maxSize)}`);
            return false;
        }
        
        // Check file type
        if (!this.options.allowedTypes.includes(file.type)) {
            this.showError('Invalid file type. Please select an image file.');
            return false;
        }
        
        return true;
    }
    
    showPreview(file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            this.previewImg.src = e.target.result;
            this.uploadContent.classList.add('hidden');
            this.uploadPreview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
    
    uploadFile(file) {
        this.showProgress();
        
        const formData = new FormData();
        formData.append('image', file);
        formData.append('type', this.options.type);
        formData.append('target_id', this.options.targetId);
        
        fetch('upload-image.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            this.hideProgress();
            
            if (data.success) {
                this.showSuccess(data.message);
                this.onSuccess && this.onSuccess(data);
            } else {
                this.showError(data.error);
                this.onError && this.onError(data.error);
            }
        })
        .catch(error => {
            this.hideProgress();
            this.showError('Upload failed. Please try again.');
            this.onError && this.onError(error);
        });
    }
    
    showProgress() {
        this.uploadContent.classList.add('hidden');
        this.uploadPreview.classList.add('hidden');
        this.uploadProgress.classList.remove('hidden');
        
        // Animate progress bar
        const progressBar = this.uploadProgress.querySelector('.bg-primary-600');
        let width = 0;
        const interval = setInterval(() => {
            width += Math.random() * 15;
            if (width > 90) width = 90;
            progressBar.style.width = width + '%';
        }, 200);
        
        this.progressInterval = interval;
    }
    
    hideProgress() {
        if (this.progressInterval) {
            clearInterval(this.progressInterval);
        }
        this.uploadProgress.classList.add('hidden');
    }
    
    showSuccess(message) {
        this.showMessage(message, 'success');
    }
    
    showError(message) {
        this.showMessage(message, 'error');
    }
    
    showMessage(message, type) {
        // Remove existing messages
        const existingMessage = this.container.querySelector('.upload-message');
        if (existingMessage) {
            existingMessage.remove();
        }
        
        const messageDiv = document.createElement('div');
        messageDiv.className = `upload-message mt-2 p-2 rounded text-sm ${
            type === 'success' ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300' : 
            'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300'
        }`;
        messageDiv.textContent = message;
        
        this.container.appendChild(messageDiv);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (messageDiv.parentNode) {
                messageDiv.remove();
            }
        }, 5000);
    }
    
    removeImage() {
        this.uploadContent.classList.remove('hidden');
        this.uploadPreview.classList.add('hidden');
        this.fileInput.value = '';
        this.onRemove && this.onRemove();
    }
    
    formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    
    // Public methods
    setTargetId(targetId) {
        this.options.targetId = targetId;
    }
    
    setType(type) {
        this.options.type = type;
    }
    
    reset() {
        this.uploadContent.classList.remove('hidden');
        this.uploadPreview.classList.add('hidden');
        this.uploadProgress.classList.add('hidden');
        this.fileInput.value = '';
        
        // Remove messages
        const messages = this.container.querySelectorAll('.upload-message');
        messages.forEach(msg => msg.remove());
    }
}

// Initialize image uploads on page load
document.addEventListener('DOMContentLoaded', function() {
    // Auto-initialize elements with data-image-upload attribute
    document.querySelectorAll('[data-image-upload]').forEach(element => {
        const type = element.dataset.type || 'profile';
        const targetId = element.dataset.targetId || '';
        
        new ImageUpload(element.id, {
            type: type,
            targetId: targetId
        });
    });
});
