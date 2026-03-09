@extends ('master')
@section ('content')



<table>
    <tr>
        <th>User ID</th>
        <th>User Name</th>
        <th>User Email</th>
        <th>User Password</th>
        <th>User Status</th>
    </tr>

    @foreach ($user as $item)
    
    <tr>
    <td>{{$item->uid}}</td>
        <td>{{$item->user_name}}</td>
        <td>{{$item->user_email}}</td>
        <td>{{$item->mob_no}}</td>
        <td>{{$item->pass}}</td>
    </tr>

@endforeach
    
</table>
@stop