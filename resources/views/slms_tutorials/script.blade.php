<script>
    window.addEventListener('openCreateModal', event => {
        
        $("#showCreateModel").modal('show');  
    })
    window.addEventListener('closeModal', event => {
        
        $("#showCreateModel").modal('hide');  
    })
    // For Delete Tutorial
    window.addEventListener('openDeleteModal', event => {
        
        $("#deleteTutorial").modal('show');  
    })
    window.addEventListener('closeDeleteModal', event => {
        
        $("#deleteTutorial").modal('hide');  
    })
    // set timeout for flash message
    window.addEventListener('setTimeout', event => {
        setTimeout(()=>{
            $("#alert").hide();  

        }, 7000);
    })
   
   
</script>