


$(document).ready(function(){
    
    $('.progress').each(function(){
        if($(this).is(':checked')){
            $(this).closest('.task-control').addClass('done');
        }
    });

   
    $('.edit-button').on('click', function(){
        var $task = $(this).closest('.task-container-card');
        $task.find('.item-controls').addClass('hidden');
        $task.find('.edit-task').removeClass('hidden');
    });

   
    $('.progress').on('click', function(){
        const $item = $(this).closest('.task-control'); 
        if($(this).is(':checked')){
            $item.addClass('done');
        } else {
            $item.removeClass('done');
        }
    });

    $('.progress').on('change',function(){
        const id = $(this).data('task-id');
        const status = $(this).is(':checked') ? 'concluida' : 'pendente';
        $.ajax({
            url:'../actions/update-progress.php',
            method: 'POST',
            data:{id: id, status: status},
            dataType: 'json',
            success: function(response){
                if(response.success){

                }else{
                    alert('Erro ao editar a tarefa');
                }
            },
            error: function() {
                alert('Ocorreu um erro');
            }
        });

    });
});
