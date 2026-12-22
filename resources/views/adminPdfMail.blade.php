<!DOCTYPE html>
<html lang="en">
<head>
    <title>New Applicant Alert</title>
    @vite('resources/css/app.css')
</head>
<body>
    <div style=" background-color:white; color: black; font-size: 16px; font-family:'Times New Roman', Times, serif; ">
        <p>
            <img src="{{ $message->embed(public_path('assets/icons/DPS_new.png')) }}" alt="Deerwalk Pokhara School" style="width:220px; height:auto;">
        </p>
        <p>Dear Admin,</p>
        <p>A new applicant has applied for admission for Deerwalk Pokhara School through DPS online form.<br/>
        <br/>Please find the details in the pdf attachment below,
        </p>
        <p>Best regards,<br>Deerwalk Pokhara School</p>
        <p>--</p>
        <p>Deerwalk Pokhara School, Pokhara-10, Ramghat, Kaski, Nepal. <br>
        <span style="color:#21AA8C">Contact:</span> 061589171, 061586045 <br>
        <a href="https://deerwalk.edu.np/pokhara-school">deerwalk.edu.np/pokhara-school</a></p>
    </div>
</body>
</html>
