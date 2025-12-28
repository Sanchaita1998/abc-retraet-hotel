document.getElementById("hotel")?.addEventListener("change", function(){
  fetch("get-rooms.php?hotel_id="+this.value)
  .then(res=>res.text())
  .then(data=>{
    document.getElementById("room").innerHTML=data;
  });
});
