<script type="text/javascript" src="core/jquery_autocomplete/jquery-ui-1.8.16.autocomplete.min.js"></script>
<link rel='StyleSheet' href="core/jquery_autocomplete/jquery-ui-1.8.16.autocomplete.css" type='text/css'>
<style>
    .ui-autocomplete-loading {
        background: white url('core/wait.gif') right center no-repeat;
    }

    .ui-autocomplete {
        max-height: 300px;
        overflow-y: auto;
        overflow-x: hidden;
        padding-right: 10px;
        font-family: "tahoma";
    }

</style>
<script type="text/javascript">
    var subject = "group";
    $(function () {
        $("#tabs").tabs();
    });

    function configSearch() {
        $("#txt_search").autocomplete({
            source: "search.php?type=" + subject,
            minLength: 1,
            autoFocus: true,
            delay: 0,
            select: function (event, ui) {
                document.getElementById("searchedId").value = ui.item.id;
                redirect_to_target();
            }
        });
    }

    function redirect_to_target() {
        var id = document.getElementById("searchedId").value;
        if (id != "") {
            switch (subject) {
                case "group":
                    window.location = "group/group_add.php?id=" + id;
                    break;
                case "subject":
                    window.location = "subject/subject.showlist.php?subject_id=" + id;
                    break;
            }
        }
    }

    function setCondition() {
        var selected = $("#tabs").tabs("option", "selected");
        switch (selected) {
            case 0:
                subject = "group";
                break;
            case 1:
                subject = "subject";
                break;
        }
        configSearch();
    }
</script>
<center>
    <div class="search">
        <div id="tabs">
            <ul>
                <?php
                $aut = getAuthorised();
                if ($aut[0] == 1) {
                    ?>
                    <li><a href="#tabs-1"><?php echo $title_class; ?></a></li>
                    <li><a href="#tabs-1"><?php echo $title_syllabus; ?></a></li>
                <?php }
                ?>
            </ul>
            <div id="tabs-1">

                <div class="demo">
                    <div>
                        <label for="txt_search"><b><?php echo $title_search; ?>: </b></label>
                        <input id="txt_search" style="width: 350px" onfocus="setCondition();"/>
                    </div>
                </div><!-- End demo -->
            </div>
            <input type="hidden" name="isearchedIdd" id="searchedId"/>
        </div>

    </div><!-- End demo -->
</center>