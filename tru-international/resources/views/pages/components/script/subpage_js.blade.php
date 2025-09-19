<script>
    function redirectToSearch(){const searchValue=document.getElementById('nav-search').value.trim();if(searchValue){window.location.href=`/search?value=${encodeURIComponent(searchValue)}`}}
    document.getElementById('nav-search').addEventListener('keypress',function(event){if(event.key==='Enter'){redirectToSearch()}});const toggler=document.getElementById('offcanvasToggler');window.addEventListener("load",initialize);toggler.addEventListener('click',toggleMenu);function initialize(){AOS.init({once:!0});var dropdowns=document.querySelectorAll('.nav-item.dropdown');dropdowns.forEach(dropdown=>{dropdown.addEventListener('mouseenter',showDropdownMenu);dropdown.addEventListener('mouseleave',hideDropdownMenu)})}
    function showDropdownMenu(event){event.currentTarget.querySelector('.dropdown-menu').classList.add('show')}
    function hideDropdownMenu(event){event.currentTarget.querySelector('.dropdown-menu').classList.remove('show')}
    function toggleMenu(){toggler.classList.toggle('collapsed')}
</script>