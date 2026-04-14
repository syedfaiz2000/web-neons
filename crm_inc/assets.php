<!-- Chat Code -->
<?= $webData['chat_code']; ?>


<!-- <script type="text/javascript">
    window.zESettings = {
        webWidget: {
            chat: {
                connectOnPageLoad: false        
            }
        }
    };

    $(function() {
        $('.chatt, .chat').click(function(){             
                $zopim.livechat.window.toggle();         
        });  
    });

    window.addEventListener("load",()=>{
        window.setTimeout(()=>{
            let srcpt = document.createElement("script");
            let bdy = document.querySelector("body");
            srcpt.setAttribute("src","https://static.zdassets.com/ekr/snippet.js?key=dcb9c443-bca0-4f5b-94c0-6f44d6636841");
            srcpt.setAttribute("id","ze-snippet");
            bdy.appendChild(srcpt);
        },4000);
    });

</script> -->




<!-- <script>
    const websiteLink = "https://digitdesignstudios.com";
    const bodyChat = document.getElementsByTagName("body");
    $(bodyChat).on("mouseover keydown touchstart wheel", function() {
        $(this).off("mouseover keydown touchstart wheel");
        const e = new Worker(websiteLink + "/js/chat-code.js");
        e.postMessage("CHAT WEB WORKER START"), e.onmessage = function(e) {
            var t = document.createElement("script");
            t.id = "ze-snippet", t.src = e.data, document.body.appendChild(t)
        }
    });

    const websiteLink2 = "https://www.digitdesignstudios.com";
    const bodyChat2 = document.getElementsByTagName("body");
    $(bodyChat2).on("mouseover keydown touchstart wheel", function() {
        $(this).off("mouseover keydown touchstart wheel");
        const e = new Worker(websiteLink2 + "/js/chat-code.js");
        e.postMessage("CHAT WEB WORKER START"), e.onmessage = function(e) {
            var t = document.createElement("script");
            t.id = "ze-snippet", t.src = e.data, document.body.appendChild(t)
        }
    });
</script> -->





<!-- Mouse Flow -->
<?= $webData['mouse_flow']; ?>

<?php include 'demo.php' ?>