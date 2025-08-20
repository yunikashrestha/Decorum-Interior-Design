<div class="footer">
        <div style="display: flex;justify-content: space-between;padding:0 50px">
            <div style="display:flex;gap:100px;padding-left: 50px;">
                <div style="display:grid;gap:50px">
                    <div>ABOUT US</div>
                    <div>
                        The Team<br><br>
                        Company<br><br>Locations
                    </div>
                </div>
                <div>
                    <div style="display:grid;gap:50px">
                        <div>CUSTOMER SUPPORT</div>
                        <div>Interior Design <br><br>Blog<br><br>Contact us</div>
                    </div>
                </div>
            </div>

            <div style="display:grid;gap:30px;">
                <div>JOIN OUR COMMUNITY</div>
                <div style="display: flex;gap:25px;justify-content: center;">
                    <div>
                        <i class="fa-brands fa-facebook-f" style="color: #f3f4f7;font-size: 20px;"></i>
                    </div>
                    <div>
                        <i class="fa-brands fa-instagram" style="color: #ffffff;font-size: 20px;"></i>
                    </div>
                    <div>
                        <i class="fa-brands fa-pinterest-p" style="color: #f8f9fc;font-size: 20px;"></i>
                    </div>
                </div>
            </div>
        </div>
        <hr style="color:white;margin-top:20px;padding-left: 0;">

        <div style="padding:30px 0 0px 100px">
            <img src="images/logo2.png" height="30px" width="60px">
        </div>
    </div>
    <script>
        let profile=document.querySelector('.profile')
        let logout=document.querySelector('.logout')
        profile.addEventListener('click',function(){
            if(logout.style.display=='none')
                logout.style.display='flex';
            else
                logout.style.display='none'
        })
    </script>