<div>
{{ 
 print_r($xyz)    
    
}} 
<table border ="1">
<tr>
<td>name</td>
<td>email</td>
<td>password</td>
</tr>
@foreach ($xyz as $xyz )    
@endforeach
<tr>
    <td>{{$xyz->name}}</td>
    <td>{{$xyz->email}}</td>
    <td>{{$xyz->password}}</td>
</tr> 
</div>