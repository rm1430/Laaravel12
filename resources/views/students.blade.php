<div>
    <h1>Students List</h1>
    <table border="1" cellpadding="10">
        <tr>
            <td>Name</td>
            <td>Email</td>
            <td>Batch</td>
        </tr>
        @foreach ($data as $student)
        <tr>
            <td>{{$student->name}}</td>
            <td>{{$student->email}}</td>
            <td>{{$student->batch}}</td>
        </tr>
        @endforeach
    </table>
    <!-- It is never too late to be what you might have been. - George Eliot -->
</div>
