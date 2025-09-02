document.addEventListener('DOMContentLoaded',function(){

    // TinyMCE init
tinymce.init({
    selector: '#article-content',
    plugins: 'autolink lists link image charmap print preview hr anchor pagebreak',
    toolbar_mode: 'floating',
    height: 500
});

// Previzualizare imagine principală
document.getElementById('featured-image').addEventListener('change', function() {
    const preview = document.getElementById('featured-preview');
    const fileInfo = document.getElementById('featured-file-info');
    preview.innerHTML = '';
    fileInfo.innerHTML = '';

    if (this.files && this.files[0]) {
        const file = this.files[0];
        if (!file.type.startsWith('image/')) return;

        fileInfo.innerHTML = `<i class="fas fa-check-circle"></i> ${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;
        fileInfo.className = 'file-info active';

        const reader = new FileReader();
        reader.onload = function(e) {
            const previewDiv = document.createElement('div');
            previewDiv.className = 'image-preview-item';
            previewDiv.innerHTML = `
                <img src="${e.target.result}" alt="Previzualizare imagine principală">
                <div class="image-overlay">
                    <span class="image-label">Previzualizare Imagine Principală</span>
                </div>
            `;
            preview.appendChild(previewDiv);
        };
        reader.readAsDataURL(file);
    }
});

// Previzualizare imagini suplimentare
document.getElementById('additional-images').addEventListener('change', function() {
    const preview = document.getElementById('additional-preview');
    const fileInfo = document.getElementById('additional-file-info');
    preview.innerHTML = '';
    fileInfo.innerHTML = '';

    if (this.files && this.files.length > 0) {
        const fileCount = this.files.length;
        const totalSize = Array.from(this.files).reduce((sum, file) => sum + file.size, 0);
        fileInfo.innerHTML = `<i class="fas fa-check-circle"></i> ${fileCount} selectate (${(totalSize / 1024 / 1024).toFixed(2)} MB total)`;
        fileInfo.className = 'file-info active';

        Array.from(this.files).forEach((file, i) => {
            if (!file.type.startsWith('image/')) return;

            const reader = new FileReader();
            reader.onload = function(e) {
                const previewDiv = document.createElement('div');
                previewDiv.className = 'image-preview-item';
                previewDiv.innerHTML = `
                    <img src="${e.target.result}" alt="Previzualizare galerie">
                `;
                preview.appendChild(previewDiv);
            };
            reader.readAsDataURL(file);
        });
    }
});

// Validare formular
document.getElementById('article-form').addEventListener('submit', function(e) {
    const submitButton = e.submitter;
    const isSubmittingArticle = submitButton && submitButton.name === 'submit_article';

    const title = document.getElementById('article-title').value.trim();
    if (!title) {
        e.preventDefault();
        alert('Te rugăm să introduci un titlu pentru articolul tău.');
        document.getElementById('article-title').focus();
        return false;
    }

    if (isSubmittingArticle) {
        const content = tinymce.get('article-content').getContent({ format: 'text' }).trim();
        if (!content) {
            e.preventDefault();
            alert('Te rugăm să adaugi conținut articolului înainte de trimitere.');
            tinymce.get('article-content').focus();
            return false;
        }

        const featuredImageInput = document.getElementById('featured-image');
        const hasExistingFeaturedImage = document.querySelector('.existing-image-preview img');

        if (!featuredImageInput.files.length && !hasExistingFeaturedImage) {
            e.preventDefault();
            alert('Te rugăm să selectezi o imagine principală înainte de trimiterea articolului.');
            featuredImageInput.focus();
            return false;
        }

        if (content.length < 100) {
            e.preventDefault();
            alert('Conținutul articolului trebuie să aibă cel puțin 100 de caractere.');
            tinymce.get('article-content').focus();
            return false;
        }

        if (!confirm('Ești sigur că vrei să trimiți acest articol? După trimitere, va fi trimis spre revizuire editorilor.')) {
            e.preventDefault();
            return false;
        }
    }

    if (submitButton && submitButton.name === 'save_draft') {
        if (!confirm('Salvezi acest articol ca ciornă?')) {
            e.preventDefault();
            return false;
        }
    }
});

});