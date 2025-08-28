$(document).ready(function() {

    $(".controls-container").hide();

    let count = 0;

    $("#choice1Q2")
        .draggable({
        containment:".container",
        zIndex: 100,
        revert: "invalid"
    });

    $("#choice2Q2")
        .draggable({
        containment:".container",
        zIndex: 100,
        revert: "invalid"
    });

    $("#choice3Q2")
        .draggable({
        containment:".container",
        zIndex: 100,
        revert: "invalid"
    });

    $("#choice4Q2")
        .draggable({
        containment:".container",
        zIndex: 100,
        revert: "invalid"
    });

    $("#choice5Q2")
        .draggable({
        containment:".container",
        zIndex: 100,
        revert: "invalid"
    });

    $("#choice6Q2")
        .draggable({
        containment:".container",
        zIndex: 100,
        revert: "invalid"
    });

    $("#emptyBox1").droppable({
        tolerance: "intersect",
        drop: function(event, ui){
            $(ui.draggable).detach().css({top: 0,left: 0}).appendTo(this);
            $(ui.draggable).data("dropped", true);
            
            if(ui.draggable.attr("id") === "choice5Q2"){
                $(event.target).addClass("dropped");
                if (!$(ui.draggable).hasClass("dropped")) {
                count+=1;
                }
            }

            if (count === 3){
                $("#result").text("You Won!");
                $(".controls-container").show();
            }
            $("#points").text(count);

        },
        out: function(event, ui){
            var $this = $(this);

            if ($(ui.draggable).data("dropped") && $(ui.draggable).attr("id") === "choice5Q2") {
                $(ui.draggable).detach().appendTo($("#choicesContainer")).data("dropped", false);
                count--;
                
            }else{
                $(ui.draggable).detach().appendTo($("#choicesContainer")).data("dropped", false);
            }
            $("#points").text(count);
        }
    });

    $("#emptyBox2").droppable({
        tolerance: "intersect",
        drop: function(event, ui){
            $(ui.draggable).detach().css({top: 0,left: 0}).appendTo(this);
            $(ui.draggable).data("dropped", true);

            if(ui.draggable.attr("id") === "choice6Q2"){
                $(event.target).addClass("dropped");
                if (!$(ui.draggable).hasClass("dropped")) {
                count+=1;
                }
            }

            if (count === 3){
                $("#result").text("You Won!");
                $(".controls-container").show();
            }
            $("#points").text(count);
        },
        out: function(event, ui){
            var $this = $(this);

            if ($(ui.draggable).data("dropped") && $(ui.draggable).attr("id") === "choice6Q2") {
                $(ui.draggable).detach().appendTo($("#choicesContainer")).data("dropped", false);
                count--;
                
            }else{
                $(ui.draggable).detach().appendTo($("#choicesContainer")).data("dropped", false);
            }
        }
    });

    $("#emptyBox3").droppable({
        tolerance: "intersect",
        drop: function(event, ui){
            $(ui.draggable).detach().css({top: 0,left: 0}).appendTo(this);
            $(ui.draggable).data("dropped", true);

            if(ui.draggable.attr("id") === "choice2Q2"){
                $(event.target).addClass("dropped");
                if (!$(ui.draggable).hasClass("dropped")) {
                count+=1;
                }
            }

            if (count === 3){
                $("#result").text("You Won!");
                $(".controls-container").show();
            }
            $("#points").text(count);

        },
        out: function(event, ui){
            var $this = $(this);
            $this.removeClass("dropped").css("background-color", "");

            if ($(ui.draggable).data("dropped") && $(ui.draggable).attr("id") === "choice2Q2") {
                $(ui.draggable).detach().appendTo($("#choicesContainer")).data("dropped", false);
                count--;
                
            }else{
                $(ui.draggable).detach().appendTo($("#choicesContainer")).data("dropped", false);
            }
            $("#points").text(count);

        }
    });
});
