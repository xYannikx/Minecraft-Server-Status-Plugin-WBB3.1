{cycle name=mcCycle values='container-1,container-2' print=false advance=false}
<div class="{cycle name=mcCycle}">
    <div class="containerIcon">
        <img src="{icon}minecraftM.png{/icon}" alt="" />
    </div>
    <div class="containerContent">
        <h3><a href="index.php?page=Minecraft">{@$mcIndexName}</a></h3>
        <p class="smallFont">
            {if $mcIndexStatus.players.online == 1}
                {lang}wbb.minecraft.usersOnline.single{/lang}
            {else}
                {lang}wbb.minecraft.usersOnline.multiple{/lang}
            {/if}
        </p>
        <p>
            {if $mcIndexStatus.players.list|isset}
                {implode from=$mcIndexStatus.players.list item=mcPlayer}{@$mcPlayer}{/implode}
            {/if}
        </p>
    </div>
</div>