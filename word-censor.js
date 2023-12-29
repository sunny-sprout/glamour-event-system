
function editReview() {
    const textarea = document.getElementById('userreview');
    let badwords = /fuck|shit|bullshit|die|hell|arse|ass|bastard|stupid|bitch|bloody|cock|crap|damn|dick|nigga|pigfucker|prick|piss|pussy|slut|whore|turd|twat|wanker|bollocks|cunt|balls|tit|wiener|penis|twot|blowjob|sex|puta|putangina|gago|pota|tae|punyeta|putang ina mo|pakshet|bwisit|leche|lintik|ulol|tarantado|hayop|tangina|taena|kingina|puking ina|amputa|ogag|gaga|kagaguhan|buset|bwiset|burat|ratbu|kupal|ungas|hinayupak|punyeta|ungas|pucha|puchanggala|puchangina|pesteng yawa/gi;
    let userreview1 = textarea.value;
    let userreview2 = userreview1.replace(badwords,'******');
    document.getElementById('userreview').value = userreview2;

}

document.getElementById('submitreview').addEventListener('click', editReview);

