function palindrome(str1){
    
    if(str1==""){
        if(str1==str2){
            return "palindrome";
        }
        else{
            return "not palindrome"
        }
    }
    else{
        return palindrome(slice(1))+str2.push(str1[0]);
    }
}
console.log(palindrome("jonnada"))