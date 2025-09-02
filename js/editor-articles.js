document.addEventListener('DOMContentLoaded',function(){

const feedbackModal = document.getElementById("provideFeedbackModal");
const closeButtons = document.getElementsByClassName("close");

    document.querySelectorAll('.provide-feedback').forEach(button => {
    button.addEventListener('click', function() {
        const articleId = this.getAttribute('data-id');
        const articleTitle = this.getAttribute('data-title');
        
        document.getElementById('feedback-article-id').value = articleId;
        document.getElementById('feedback-article-title').textContent = articleTitle;
        
        
        feedbackModal.style.display = "block";
    });
});

for (let i = 0; i < closeButtons.length; i++) {
    closeButtons[i].addEventListener('click', function() {
        feedbackModal.style.display = "none";
    });
}

window.addEventListener('click', function(event) {
    if (event.target == feedbackModal) {
        feedbackModal.style.display = "none";
    }
});
});