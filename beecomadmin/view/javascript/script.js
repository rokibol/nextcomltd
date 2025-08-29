$(document).ready(function () {
    var dataLeft = [
        {
            id: 1,
            parent_id: 0,
            title: 'Branch 1',
            level: 1,
        },
        {
            id: 2,
            parent_id: 1,
            title: 'Branch 1',
            level: 2,
        },
        {
            id: 3,
            parent_id: 1,
            title: 'Branch 3',
            level: 2,
        },
        {
            id: 4,
            parent_id: 3,
            title: 'Branch 4',
            level: 3,
        },
        {
            id: 5,
            parent_id: 3,
            title: 'Branch 5',
            level: 3,
        },
        {
            id: 6,
            parent_id: 1,
            title: 'Branch 6',
            level: 2,
        },
        {
            id: 7,
            parent_id: 0,
            title: 'Branch 7',
            level: 1,
        },
        {
            id: 8,
            parent_id: 1,
            title: 'Branch 8',
            level: 2,
        },
        {
            id: 9,
            parent_id: 1,
            title: 'Branch 9',
            level: 2,
        },
        {
            id: 10,
            parent_id: 9,
            title: 'Branch 10',
            level: 3,
        },
    ];

    var user_token = $("#userToken").val();

    $.ajax({
        url: 'index.php?route=shopkeeper/shopper_area_zone/getShopperAreZoneTree&user_token='+user_token,
        dataType: 'json',
        beforeSend: function() {
            //$("#loading_" + club_bonus_fund_id).text("Loading...");
        },
        complete: function() {
            //$(element).LoadingOverlay("hide");
        },
        success: function(json) {
            console.log(json);
            //areaZonePopulation(json);
        },
        error: function(msg) {
            console.log(msg);
            
        }
    });

    function areaZonePopulation(zone_content) {
        console.log(zone_content);
        const leftTreeId = '#left-tree';
        const leftSortable = new TreeSortable({
            treeSelector: leftTreeId,
        });

        const $leftTree = $(leftTreeId);
        const $content = zone_content.map(leftSortable.createBranch);
        $leftTree.html($content);
        leftSortable.run();
        
        const delay = () => {
            return new Promise(resolve => {
                setTimeout(() => {
                    resolve();
                }, 1000);
            });
        };
    
        leftSortable.onSortCompleted(async (event, ui) => {
            await delay();
            console.log('left tree', ui.item);
            //console.log(event.target);
        });
    
        leftSortable.addListener('click', '.add-child', function (event, instance) {
            event.preventDefault();
            instance.addChildBranch($(event.target));
        });
    
        leftSortable.addListener('click', '.add-sibling', function (event, instance) {
            event.preventDefault();
            instance.addSiblingBranch($(event.target));
        });
    
        leftSortable.addListener('click', '.remove-branch', function (event, instance) {
            event.preventDefault();
    
            const confirm = window.confirm('Are you sure you want to delete this branch?');
            if (!confirm) {
                return;
            }
            instance.removeBranch($(event.target));
        });
    }
});
