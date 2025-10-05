<style>
.containerLogo {
    position: fixed;
    display: flex;
    justify-content: center;
    align-items: center;
    bottom: 10px;
    left: 10px;
    width: 100px;
    height: 100px;
    cursor: pointer;
    z-index: 2;
}

.containerLogo img {
    width: 60px;
    height: 60px;
    opacity: 0.8;
}

.containerLogo img:hover {
    width: 70px;
    height: 70px;
    opacity: 1;
}
</style>

<div class="containerLogo" onclick="window.location.href='#top'">
    <img src="assets/img/top.png">
</div>