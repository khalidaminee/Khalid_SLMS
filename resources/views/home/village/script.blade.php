<script>
    function get_District(){
        var province_id = $('#province').val();
        console.log('province_id');
        $.ajax({
            url: "get_district",
            method: "get",
            data: {'id': province_id},
            dataType: 'html',
            success: function(data){
                $('#district').html(data);
            },
            error: function(){
                alert("Internal Error.");
            }
        });
    }
    function get_EditDistrict(){
        var province_id = $('#edit_province').val();
        console.log(province_id);
        $.ajax({
            url: "get_editdistrict",
            method: "get",
            data: {'id': province_id},
            dataType: 'html',
            success: function(data){
                $('#edit_district').html(data);
            },
            error: function(){
                alert("Internal Error.");
            }
        });
    }
 
</script>