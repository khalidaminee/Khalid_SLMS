<script>

    const startingMinutes = document.getElementById('count_down').innerText;
    if(startingMinutes != 0 || stratingMinutes != ''){
        let time = startingMinutes * 60;
    
        const countDown = document.getElementById('count_down');

        setInterval(updateCountDown, 1000);

        
        function updateCountDown(){
            const minutes = Math.floor(time / 60);
            let seconds = time % 60;

            seconds = seconds < 10 ? '0' + seconds : seconds;
            countDown.innerHTML = `${minutes} {{\LaravelLocalization::transRoute('message.minutes')}} : ${seconds} {{\LaravelLocalization::transRoute('message.seconds')}}`;
            time--;
            if(minutes == 0 && seconds <= 59){
                countDown.style.color = "red";
            }
            if(minutes == 0 && seconds == 01){
                var form = $('#storeTestForm').serialize();
                var method = $('#storeTestForm').attr('method');
                var path = $('#storeTestForm').attr('action');
                $.ajax({
                    data: form,
                    method: method,
                    url: path,
                    success: function(data){
                       
                        $('#storeTestForm').hide();
                        $('#testFormCard').hide();
                        $('#timer-alert').show();
                        $('#check-result').show();
                        
                    }
                })
            }
            
        
            
        }
    }
    
</script>  