<footer class="volt-footer">
    &copy; 2025 <strong>VOLT</strong> Enjoy Your Place.
</footer>

<script 
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" 
    crossorigin="anonymous">
</script>
    
<script>
    // Console log tetap di sini
    const isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
    console.log("Status Login:", isLoggedIn); 
</script>

<script src="assets/script.js"></script>

</body>
</html>