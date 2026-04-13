function likeAjax(id_comment, id_view){
    console.log(`id_comment : ${id_comment}, id_view: ${id_view}`);

    $.ajax({
        url: '/view/getout-like?id_comment='+id_comment+'&id_view='+id_view,
        success: function(res){
            $(".like_container_"+id_comment).html(`<div style="color:red;cursor:pointer" onclick = "removeLikeAjax(${id_comment}, ${id_view});">❤</a> ${res} likes`);
        }
    })

}  



function removeLikeAjax(id_comment, id_view){
    $.ajax({
        url: '/view/remove-like?id_comment='+id_comment+'&id_view='+id_view,
        success: function(res){
            console.log('123');
            $(".like_container_"+id_comment).html(`<div style="color:black;cursor:pointer" onclick = "likeAjax(${id_comment}, ${id_view});">❤</a> ${res} likes`);
        }
    })
}