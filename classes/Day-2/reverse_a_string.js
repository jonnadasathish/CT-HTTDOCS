function reverse_a_string(str){
    if(str==""){
        return "";
    }
    else{
        return reverse_a_string(str.slice(1))+str[0];
    }
}
console.log(reverse_a_string("hello"))
