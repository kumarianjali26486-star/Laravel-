<html>
    <head>
        <style>
            .container{
                height:250px;
                width:400px;
                border:5px solid black;
                margin-left:500px;
                margin-top:100px;
            }
            h2{
                text-align:center;
            }
            </style>
    </head>
    <body>
     <div class=container>
    <h2>Admin login</h2>
     @error('user')
        <div class="text-red-500">{{$message}}</div>
        @enderror
     <form action="admin-login" method="post">
        @csrf
    <div>
        <label for="" style="margin-left:5px;"> Name:</label>
        <input type="text" placeholder="Enter Admin Name" name="name" style="margin-left:35px;">
        @error('name')
        <div style="text-red-500">{{$message}}</div>
        @enderror
        </div><br><br>
         <div>
        <label for="" style="margin-left:2px;">Password:</label>
        <input type="Password" placeholder="Enter Admin Password" name="password" style="margin-left:15px;">
         @error('password')
        <div class="text-red-500">{{$message}}</div>
        @enderror
        </div><br>
        <button type="submit" style="margin-left:50px;width:200px;height:30px;border-radius:5px;background-color:skyblue;">Login</button>
    </form> 
</div>
</body>
</html>
