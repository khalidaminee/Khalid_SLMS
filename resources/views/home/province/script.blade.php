<script>
  
    function edit_province($province_id){
        
        var method = "get";
        var url = "{{URL::asset('province/edit')}}"+$province_id;
        $.ajax({
            method: method,
            url: url,
            success: function(province){
                var province = province.province;
                $('#edit_province_name').val(province.name);
               
                
                
                
            }
        });
    }
</script>