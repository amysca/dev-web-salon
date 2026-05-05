// CONFIRMATION SUPPRESSION
document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', function(e){
        if(!confirm("⚠️ Confirmer la suppression ?")){
            e.preventDefault();
        }
    });
});

