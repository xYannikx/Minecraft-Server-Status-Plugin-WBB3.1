{include file="documentHeader"}
<head>
    <title>Minecraft - {PAGE_TITLE}</title>
    {include file='headInclude'}
</head>
<body>
{include file='header'}
<div id="main">
    <div class="mainHeadline">
        <img src="{icon}minecraftL.png{/icon}" alt="" />
        <div class="headlineContainer">
            <h2>Minecraft</h2>
            <p>Aktuelle Informationen zum Minecraft Server</p>
        </div>
    </div>

    <div class="border" style="border-top-left-radius: 7px; border-top-right-radius: 7px; border-bottom-left-radius: 0; border-bottom-right-radius: 0; overflow: hidden;">
        <table class="tableList">
            <thead>
                <tr class="tableHead">
                    <th colspan="2"><div><span class="emptyHead">Server Informationen</span></div></th>
                </tr>
            </thead>
            <tbody>
                <tr class="container-1">
                    <td class="columnIcon" style="width: 80px; text-align: center;">
                        <img src="https://api.mcsrvstat.us/icon/{@$mcIp}" width="64" height="64" alt="" onerror="this.src='{icon}minecraftL.png{/icon}'" />
                    </td>
                    <td class="columnText">
                        <h3 class="subHeadline">{@$mcName}</h3>
                        {if $mcStatus.online}
                            <p>
                                <img src="{icon}onlineS.png{/icon}" alt="" style="vertical-align: middle;" /> <strong style="color: #008000;">Online</strong> &middot; 
                                <strong>{@$mcStatus.players.online}</strong> / {@$mcStatus.players.max} Spieler
                            </p>
                            <p class="smallFont" style="color: #555;">
                                <strong>IP:</strong> {@$mcIp} 
                                {if $mcStatus.version|isset}&nbsp;&nbsp;&bull;&nbsp;&nbsp; <strong>Version:</strong> {@$mcStatus.version}{/if}
                                <br />
                                Rekord: {@$mcRecordPlayers} Spieler (am {@$mcRecordDate|time})
                            </p>
                        {else}
                            <p><img src="{icon}offlineS.png{/icon}" alt="" style="vertical-align: middle;" /> <strong style="color: #cc0000;">Server ist aktuell offline oder nicht erreichbar.</strong></p>
                        {/if}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    {if $mcStatus.online && $mcStatus.players.list|isset && $mcStatus.players.list|count > 0}
    <br />
    <div class="border" style="border-top-left-radius: 7px; border-top-right-radius: 7px; border-bottom-left-radius: 0; border-bottom-right-radius: 0; overflow: hidden;">
        <div class="containerHead">
            <h3><img src="{icon}membersS.png{/icon}" alt="" /> Spieler online ({@$mcStatus.players.online})</h3>
        </div>
        <div class="container-1" style="padding: 10px; overflow: hidden;">
            {foreach from=$mcStatus.players.list item=player}
                <div style="float: left; margin: 0 10px 10px 0; text-align: center; width: 60px;">
                    <img src="https://minotar.net/helm/{@$player}/48.png" alt="{@$player}" title="{@$player}" style="margin-bottom: 2px;" />
                    <div class="smallFont" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{@$player}</div>
                </div>
            {/foreach}
            <div style="clear: both;"></div>
        </div>
    </div>
    {/if}

    {if $mcStatus.online && $mcStatus.motd.html|isset}
    <br />
    <div class="border" style="border-top-left-radius: 7px; border-top-right-radius: 7px; border-bottom-left-radius: 0; border-bottom-right-radius: 0; overflow: hidden;">
        <div class="containerHead">
            <h3><img src="{icon}messageS.png{/icon}" alt="" /> MOTD</h3>
        </div>
        <div class="container-1" style="padding: 10px;">
            <div style="background-color: #111; color: #fff; padding: 10px; font-family: monospace; font-size: 1.1em; line-height: 1.4;">
                <div style="max-width: 72ch; word-wrap: break-word; white-space: pre-wrap;">{foreach from=$mcStatus.motd.html item=line}<div style="min-height: 1.2em;">{@$line}</div>{/foreach}</div>
            </div>
        </div>
    </div>
    {/if}

</div>
{include file='footer'}
</body>
</html>