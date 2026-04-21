<form method="post" action="{{ $ccav_url }}" name="redirect">
    <input type="hidden" name="encRequest" value="{{ $encRequest }}">
    <input type="hidden" name="access_code" value="{{ $access_code }}">
</form>

<script>
    document.redirect.submit();
</script>
