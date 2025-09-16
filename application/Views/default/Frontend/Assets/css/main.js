// Get search query from URL
function getSearchQuery() {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get('q') || 'Demon Slayer';
}

// Update search title and input field
function updateSearchInfo() {
    const query = getSearchQuery();
    if(query != null){
        document.getElementById('search-query').textContent = query ?? '';
        document.getElementById('search-input').value = query ?? '';
    }
}

// Initialize page
window.addEventListener('DOMContentLoaded', () => {
    updateSearchInfo();
    
    // Responsive adjustments
    function handleResize() {
        if (window.innerWidth >= 768) {
            mobileMenu.classList.remove('hidden', 'flex', 'flex-col', 'absolute', 'top-16', 'left-0', 'right-0', 'bg-dark', 'p-4', 'space-y-4', 'z-40');
            mobileMenu.classList.add('md:flex');
            
            filterSidebar.classList.remove('open');
            filterOverlay.classList.remove('open');
            document.body.style.overflow = '';
        } else {
            mobileMenu.classList.add('hidden');
        }
    }
    
    window.addEventListener('resize', handleResize);
    handleResize();
});