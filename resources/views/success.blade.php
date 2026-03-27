<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <title>TLC Registration</title>
</head>
<body>
  <div class="container">
    <center><h3 class="text-success">TLC Registration Confirmation</h3></center>
    <center><img src="public/images/banner.png" style="width: 100%; height: auto" alt=""></center>
    <div class="row">
      <div class="col-md-12">
          <p>Dear {{$data['title']}} {{$data['name']}},</p>

          <p>This to acknowledge your registration for TLC 2024.</p>

          <p style="text-align: justify">
              You have indicated interest in {{$data['package']}}

              in 
              @if($data['package'] !=null || $data['package']!="")
              {{$data['center']}} Center .

              @else
              {{$data['city']}} City .

              @endif


              We are quite excited about your enlistment into God`s army.

              Our prayer for you is that you will be channels indeed through whom the wisdom of God shall be revealed this Christmas.

              TLC Outreach is a spiritual exercise, we encourage you to begin to make personal spiritual preparations towards this outreach.

              Orientation is a prerequisite for participation in the TLC Outreach. 

              You can connect with {{$data['coordinator_name']}} on  {{$data['phone_no']}} your TLC CENTER Coordinator who will  communicate 
              other details to you about orientation & other directives on the outreach.</p>

              </p>

              <p style="text-align: justify">
              Please Note that:<br>

                  1. The registration is still on and would close officially on 18th December, 2024; your friends and acquaintances can
                   still register using: <br>
                  http://bit.ly/register-TLC (copy it and send to them)
                  <br><br>
                  2. You can support TLC globally Using: <br>
                  http://bit.ly/support-TLC<br><br>

                  3. Like our facebook page:<br>
                  http://bit.ly/likeTLC-facebook<br><br>

                  4. Connect with on telegram using:<br>
                  http://bit.ly/tlc-telegram<br><br>

                  5. Watch our videos and like our channel:<br>
                  http://bit.ly/tlc-videochannel<br><br>

                  6. Direct other inquires to: <br>
                  +2348033611009<br>
                  +2348088085757<br><br>

                  Thanks<br><br>

                  TLC Headquarters<br><br>

                  tkpmission.org<br>
                  touchinglivesatchristmas.org
                  </p>
      </div>
    </div>
  </div>
</body>
</html>