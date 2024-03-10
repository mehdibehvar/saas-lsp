<script>
    window.storage_api_key = @json(generateStorageJWTToken(auth()->id()));
</script>
