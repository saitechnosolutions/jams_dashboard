<form method="post" name="redirect" action="{{ env('CCA_URL') }}">
    <input type="hidden" name="encRequest" value="{{ $encrypted_data }}">
    <input type="hidden" name="access_code" value="{{ $access_code }}">
</form>

<script>
    document.redirect.submit();
</script>
