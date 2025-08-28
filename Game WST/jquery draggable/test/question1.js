$(document).ready(function() {

    $(".controls-container").hide();

    let count = 0;

    $("#choice1")
        .draggable({
        containment:".container",
        zIndex: 100,
        revert: "invalid"
    });

    $("#choice2")
        .draggable({
        containment:".container",
        zIndex: 100,
        revert: "invalid"
    });

    $("#choice3")
        .draggable({
        containment:".container",
        zIndex: 100,
        revert: "invalid"
    });

    $("#choice4")
        .draggable({
        containment:".container",
        zIndex: 100,
        revert: "invalid"
    });

    $("#choice5")
        .draggable({
        containment:".container",
        zIndex: 100,
        revert: "invalid"
    });

    $("#choice6")
        .draggable({
        containment:".container",
        zIndex: 100,
        revert: "invalid"
    });

    $("#emptyBox").droppable({
        tolerance: "intersect",
        drop: function(event, ui){
            $(ui.draggable).detach().css({top: 0,left: 0}).appendTo(this);
            $(ui.draggable).data("dropped", true);

            if(ui.draggable.attr("id") === "choice1"){
                $(event.target).addClass("dropped");
                if (!$(ui.draggable).hasClass("dropped")) {
                count+=1;
                }
            }
            
            if (count === 1){
                $("#result").text("You Won!");
                $(".controls-container").show();
            }
            $("#points").text(count);
        },

        out: function(event, ui){
            var $this = $(this);
            $this.removeClass("dropped").css("background-color", "");

            if ($(ui.draggable).data("dropped") && $(ui.draggable).attr("id") === "choice6Q2") {
                $(ui.draggable).detach().appendTo($("#choicesContainer")).data("dropped", false);
                count--;
                $("h3").text(count);
            }else{
                $(ui.draggable).detach().appendTo($("#choicesContainer")).data("dropped", false);
            }
        }
    });

    
});
