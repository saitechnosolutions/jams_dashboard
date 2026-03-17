<form method="POST" action="{{ route('ccavenue.pay') }}">
    @csrf

    <input type="hidden" name="course_id" value="{{ $courseId }}">
    <input type="number" name="amount" placeholder="Amount">

    <button type="submit">Pay Now</button>
</form>
