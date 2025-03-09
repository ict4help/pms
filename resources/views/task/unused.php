<!-- <script>

    window.onload = function() {
        $("#relatedAppContentDiv").show();

        $('#relatedApp').on('change', function(e){
        //$(document).on('change', '[name="related_app"]', function(e){
            $("#relatedAppContentDiv").show();
            var related_app1 = e.target.value;
            //console.log(related_app1);

           //ajax
           $.get('{{url('task-dropdown')}}?related_app=' + related_app1, function(data){

                //success data
                $('#relatedAppContent').empty(); // this is refreshing the input cell data on each clicnk or change
                $.each(data, function(create, pathObj){

                    $('#relatedAppContent').append('Please choose one');
                    $('#relatedAppContent').append('<option value="' + pathObj.id+'">'+ pathObj.name +'</option'); // this is for selection fields
                    //$('#relatedAppContent').val(pathObj.id); // this is for input fields
               });
           });
        });
    };    

</script> -->

<!-- //The script works too -->
<!-- <script>
    window.onload = function() {
        $("#relatedAppContentDiv").hide();

        //$('#relatedApp').on('click', function(e){
        $('#relatedApp').on('change', function(e){
        //$(document).on('change', '[name="related_app"]', function(e){
            $('#relatedAppContentDiv').show();
            var related_app1 = e.target.value;
            //var related_app1 = $(this).val();
            //console.log(related_app1);

            //ajax
            $.get('{{url('task-dropdown')}}?related_app=' + related_app1, function(data){
                //success data
                //$('#relatedAppContent').empty();
                $.each(data, function(create, pathObj){
                    //$('#relatedAppContent').append('Please choose one');
                    //$('#relatedAppContent').append('<option value="' + empObj.id+'">'+ empObj.id +'</option');
                    //$('#relatedAppContent').append(pathObj.id);
                    $('#relatedAppContent').val(pathObj.id);
                    //$('[name="related_app_content"]').val(pathObj.id);
               });
            });
        });
    };

</script> -->