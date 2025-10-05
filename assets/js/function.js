document.querySelectorAll('.card').forEach(element => {
  element.addEventListener('click', function() {
    const filePath = this.dataset.url;
    
    if (filePath) {
      // Method 1: Redirect langsung (untuk file yang bisa dibuka browser)
      window.location.href = filePath;
      
      // Method 2: Jika ingin force download
      // const link = document.createElement('a');
      // link.href = filePath;
      // link.download = filePath.split('/').pop(); 
      // link.click();
    }
  });
});