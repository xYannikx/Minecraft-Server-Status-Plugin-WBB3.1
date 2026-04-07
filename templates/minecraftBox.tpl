<div class="border titleBarPanel boxMinecraft" id="box{$box->boxID}">
    <div class="containerHead">
        <div class="containerIcon">
            <a href="javascript: void(0)" onclick="openList('{@$box->getStatusVariable()}', { save:true })"><img src="{icon}minusS.png{/icon}" id="{@$box->getStatusVariable()}Image" alt="" /></a>
        </div>
        <div class="containerContent">
            <h3><a href="index.php?page=Minecraft" id="boxMinecraftLink">{@$box->mcName}</a></h3>
        </div>
    </div>
    <div class="container-1" id="{@$box->getStatusVariable()}">
        <div class="boxMinecraftContent" style="padding: 5px;">
            {if $box->mcStatus.online}
                <div style="text-align: center; margin-bottom: 5px;">
                    <img src="{icon}onlineS.png{/icon}" alt="" style="vertical-align: middle;" /> <strong style="color: #008000;">Online</strong><br />
                    <span class="smallFont"><strong>{if $box->mcStatus.players.online|isset}{@$box->mcStatus.players.online}{else}0{/if}</strong> / {if $box->mcStatus.players.max|isset}{@$box->mcStatus.players.max}{else}0{/if} Spieler</span>
                </div>

                {if $box->mcStatus.players.list|isset && $box->mcStatus.players.online > 0}
                    <ul class="clientList" style="list-style-type: none; padding-left: 0; margin: 0; border-top: 1px solid #ccc; padding-top: 5px;">
                        {foreach from=$box->mcStatus.players.list item=mcPlayer}
                        <li class="client" style="padding: 2px 0; clear:both; overflow:hidden;">
                            <div class="icons" style="float:left; margin-right: 5px;">
                                <img src="https://minotar.net/helm/{@$mcPlayer}/16.png" alt="" style="vertical-align: middle;" />
                            </div>
                            <div class="name" style="float:left; line-height: 16px;">
                                {@$mcPlayer}
                            </div>
                        </li>
                        {/foreach}
                    </ul>
                {/if}
            {else}
                <div style="text-align: center; margin-bottom: 5px;">
                    <img src="{icon}offlineS.png{/icon}" alt="" style="vertical-align: middle;" /> <strong style="color: #cc0000;">Offline</strong>
                </div>
            {/if}
        </div>
    </div>
</div>