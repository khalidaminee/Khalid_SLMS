<script>
  
    function edit_province($district_id){
        
        var method = "get";
        var url = "{{URL::asset('district/edit')}}"+$district_id;
        $.ajax({
            method: method,
            url: url,
            success: function(district){
                var district = district.district;
                $('#edit_district_name').val(district.name);
               
                
                
                
            }
        });
    }
</script>