$(document).ready(function() {

    $(".controls-container").hide();

    let count = 0;

    $(".choice")
        .draggable({
        containment:".container",
        zIndex: 100,
        revert: "invalid"
    });

    $("#emptyBox1").droppable({
        tolerance: "intersect",
        drop: function(event, ui){
            if ($(this).children().length === 0) {
                $(ui.draggable).detach().css({top: 0,left: 0}).appendTo(this);
                $(ui.draggable).data("dropped", true);
                
                if(ui.draggable.attr("id") === "choice4Q4"){
                    $(event.target).addClass("dropped");
                    if (!$(ui.draggable).hasClass("dropped")) {
                    count+=1;
                    }
                }

                if (count === 5){
                    $("#result").text("You Won!");
                    $(".controls-container").show();
                }
                $("#points").text(count);
            } else {
                $(ui.draggable).css({top: 0, left: 0});
            }
        }
        ,

        out: function(event, ui){
            var $this = $(this);

            if ($(ui.draggable).data("dropped") && $(ui.draggable).attr("id") === "choice4Q4") {
                $(ui.draggable).detach().appendTo($("#choicesContainer")).data("dropped", false);
                count--;
                
            }else{
                $(ui.draggable).detach().appendTo($("#choicesContainer")).data("dropped", false);
            }
            $("#points").text(count);
        }
        
    });

});
