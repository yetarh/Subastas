if(input.files input.files){
	const reader=new FileReader();
	reader.readAsDataURL(input.files)
}
else {
 alert("Por favor selecciona una imagen");
}
