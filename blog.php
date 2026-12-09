<?php


final class CommentSection {
    protected $commentsection = [];

    function initFile() {
        $this->commentsection = json_decode(file_get_contents("data/comments.json"), true);
        $this->removeDuplicates();
    }

    function removeDuplicates() {
      $this->commentsection = array_values( array_unique( $this->commentsection , SORT_REGULAR ) );
    }

    function readComment() {
        return $this->commentsection;
    }
    
    function addComment($commentData) {
        $this->commentsection[] = $commentData;
    }

    function uploadComment() {
        $this->removeDuplicates();
        file_put_contents("data/comments.json",json_encode($this->commentsection), LOCK_EX);
    }

    function copyToLog($uData,$cData,$senderIP,$time) {
      $userData = ["username" => $uData,"comment" => $cData,"address" => $senderIP, "timestamp" => $time];
      file_put_contents("data/data.log", json_encode($userData), FILE_APPEND | LOCK_EX);
    }

    function validation($data) {
      return htmlspecialchars($data, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

$data = new CommentSection();
$data->initFile();
if(isset($_POST['commentSubmit'])){
    $uData = $_POST['name']; 
    $cData = $_POST['commentData'];
    $name = $data->validation($uData);
    $comment = $data->validation($cData);
    $arr = ["username" => $name,"comment" => $comment];
    if ($uData != null && $cData != null) {
        $data->addComment($arr);
        $data->uploadComment();
        $senderIP = $_SERVER['REMOTE_ADDR'];
        $dateTimeSent = time();
        $data->copyToLog($uData,$cData,$senderIP,$dateTimeSent);
        $uData = null;
        $cData = null;
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

  <head>
    <meta charset="utf-8">
    <title>Aperture Unlimited</title>
    <link rel="stylesheet" href="style/style.css">
    <link rel="icon" href="data/icon.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

  </head>

  <body class="">

    <!-- NAVBAR -->
    <div class="navNavbar">

      <div class="navNavGroup checkDisplay">
        <a class="navNavItem" href="index.html">Home</a>
      </div>
      <div class="navNavGroup checkDisplay">
          <a class="navNavItem" href="contact.html">Contact</a>
          <a class="navNavItem " href="about.html">About</a>
          <a class="navNavItem " href="extras.html">Projects</a>
      </div>
      <a class="navNavItem navActive" href="blog.php">Blog</a>
      <a class="navHide navHamBurger"><i class="fa fa-bars"></i></a>
    </div>

    <div class="box-normal-flattop back-lightblue text-black margin-zero">
        <div style="height: fit-content !important;" class="flex-size-five padding-five padding-zero-t" id="flex1">
            <h1 class="text-auto font-l align-center"><br>Blog</h1>
        </div>
    </div>

    <div class="box-normal-flattop margin-five margin-zero-t back-transparent">
        <h1 class="font-ml align-center font-bold">Are younger people REALLY more likely to be illiterate? The truth of social media</h1>
        <p class="align-right font-xs"> Lily Palmer, December 2026</p>
        <img src="data/blogcover.png" class="border-radius-extreme" style="height: auto; max-width: 60%; margin: auto; display: block; overflow:">
        <p class="margin-one-t"><i>Social Media is a chain, that which binds the younger generation into endless scrolling loops. None of this is unknown, so can we really expect them to think critically?</i></p>
        <hr class="back-dark">
        <h2 class="font-bold">The Story so far:</h2>
        <p>In recent years, social media has become a central area for the younger generation to engage in a large variety of information, which has had significant impacts on their beliefs, sexualities, identities and behaviours. This article aims to use interview data to find the truth of the impacts this has on our children, and their generation. By analyzing interview data provided by Rachel M on the younger generation's engagement with social media, interesting connections can be made on how the two interact.</p>
        <p>Whilst social media platforms are advertised as primarily social spaces, over half of young adults reported that social media was their primary source of news (Mason.W and Katerina.M, 2021). The reasons for this are evident - primary news sources such as the BBC are no longer as trusted by the general population (Paul.G, 2026), with trust falling to 37% in the news as of 2025, and with more than half stating that they get their news from third-party sources like social media or video networks. Despite this, confidence in social media is reported to only be at around 22%. This begs the question - if people don't trust social media, why are they turning to it for their news sources?</p>
        <hr class="back-dark">
        <div class="box- align-center">
            <iframe class="embedVideo" src="https://www.youtube.com/embed/Vzbz--aPQLE?si=SKmcC8z3_ite5QUq" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
        <hr class="back-dark">
        <h2 class="margin-one-t font-bold">The study:</h2>
        <p>Considering how young users consistently struggle to find credible information on social media, with many not implementing lateral reading beyond checking statistics (Besharat.M, 2024), The question of what is right and wrong remains. How are they supposed to find their own identity amongst so much falsification?</p>
        <p>Hence the reason for the study - it focused on youths from 14 to 20 and asked for their experiences and feedback.</p>
        <hr class="back-dark">
        <h2 class="font-bold">What were the results of the study?</h2>
        <p>The data in the study showed a highly complex relationship between the younger generation and social media, with a stigma around the connections of the two. They were keenly aware of these negative perceptions adults had of them, and it was concluded that this may of had an impact on the study as "participants seemed to enact a distance between themselves and the platforms." (Rachel.M, 2025). Many of them talked about the low quality of social media, and that they did want to move away from social media, but struggle to do so.</p>
        <p>Mack, a participant of the study, stated the following:</p>
        <div class="back-dark margin-five text-light font-bold border-radius" style="padding: 3%">
            <p>"It's like brain rot. I feel like there's just so much like random stuff on the internet that doesn't need to be in my brain that occupies space. [...] And half the time people don't even know what I'm saying."</p>
        </div>
        <p>Most of the participants seemed to consider social media usage wasteful, even after recognising the potential benefits, but did acknowledge the "need" to be on social media in order to keep in contact with friends and understand societal norms. They knew that social media usage clearly had potential issues in regards to their mental health, but still choose to consume social media. This aligns with other studies done where the result was that if social media didn't exist at all, many would be better off, but since it does, there is a "cost" imposed on those who do not use them (Cass.S, 2026).</p>
        <p>When it came to news and political information, several of the participants had mixed opinion - some considered participation in regards to activism on social platforms to be performative, but others considered the benefits of posting about important topics. Many considered the intense language often used caused them to want to avoid such content however, such as Belle here:</p>
        <div class="back-dark margin-five text-light font-bold border-radius" style="padding: 3%">
            <p>"I think it's [social media] definitely … motivating me to speak out against certain issues, but at the same time, I feel like some of the bigger, more global issues, things can get really heated sometimes. And so, I think for me, I just choose to sort of stay away from that."</p>
        </div>
        <p>From the data, it seems that there is still a variety of opinions when it comes to social media, with many youths struggling to navigate through it on a daily basis. This social illiteracy caused by social media is causing unneeded stress of course, but also has had benefits, such as participants noting that being exposed to so many different cultures and political opinions helped them to refine and challenge their own views.</p>
        <hr class="back-dark">
        <h2 class="font-bold">What is still unknown?</h2>
        <p>There is so much that is still unknown with regard to social media usage, and the only way to know with greater accuracy is to further examine the relationship between the younger generation and social media. The long-term effects social media will have on the generation are unknown, and concerns have been raised about the issues on mental health, attention, social and sleep habits. Focusing on dealing with these issues may prove to lead to more beneficial effects later down the line (Abderrahman.K, Abdullah.A, Ahmed.K, Abdallah.R, 2023).</p>
        <hr class="back-dark">
        <div class="box- align-center">
            <iframe class="embedVideo" src="https://www.youtube.com/embed/Czg_9C7gw0o?si=Y9_pDu2fk2LPV0RY" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
        <hr class="back-dark">
        <h2 class="font-bold">Concluding thoughts, a brighter future, or disaster on the horizon?</h2>
        <p>Ultimately, social media usage and harm remains divided. Social media facilitates fast access to information, social access to friends and family and a form of entertainment. There are large concerns around the algorithms in social media, especially with the concept of users being pushed into certain "bubbles" or "echo chambers", which increases confirmation bias (Eli.P 2012).</p>
        <p>Addressing the skills needed and better supporting the younger generation should be a crucial responsibility of the future generation - we need to be the ones to bridge the gap, it isn't their fault. Algorithms that are designed to diminish critical thinking are the problem, and instead of blaming the younger generation, we should be helping them towards a better tomorrow.</p>
        <hr class="back-dark">
        <h2 class="align-center">References:</h2>
        <div class="box-normal sideBorder margin-one">
            <p class="font-xs margin-zero-b">Mason.W & Katerina.M, (2021, September) "News Consumption Across Social Media in 2021",</p>
            <a class="font-xs" href="https://www.jstor.org/stable/resrep63516?seq=1">https://www.jstor.org/stable/resrep63516?seq=1</a>
        </div>
        <div class="box-normal sideBorder margin-one">
            <p class="font-xs margin-zero-b">Paul.G, (2026, June), "Trust in news hits a new low, research suggests", BBC News,</p>
            <a class="font-xs" href="https://www.bbc.co.uk/news/articles/cvgq1py92eko">https://www.bbc.co.uk/news/articles/cvgq1py92eko</a>
        </div>
        <div class="box-normal sideBorder margin-one">
            <p class="font-xs margin-zero-b">Besharat.M, (2024, April), “Can I Trust This Information? Using Adolescent Narratives to Uncover Online Information Seeking Processes.”, Journal of Media Literacy Education,</p>
            <a class="font-xs" href="https://doi.org/10.23860/JMLE-2024-16-1-1">https://doi.org/10.23860/JMLE-2024-16-1-1</a>
        </div>
        <div class="box-normal sideBorder margin-one">
            <p class="font-xs margin-zero-b">Rachel.M, (2025, December), "Navigating Digital Realities",</p>
            <a class="font-xs" href="https://doi.org/10.1002/jaal.70028">https://doi.org/10.1002/jaal.70028</a>
        </div>
        <div class="box-normal sideBorder margin-one">
            <p class="font-xs margin-zero-b">Cass.S, (2026, March), "Social media, wasting time, and product traps", World Happiness Report,</p>
            <a class="font-xs" href="https://doi.org/10.18724/whr-4fk1-g247">https://doi.org/10.18724/whr-4fk1-g247</a>
        </div>
        <div class="box-normal sideBorder margin-one">
            <p class="font-xs margin-zero-b">Abderrahman.K, Abdullah.A, Ahmed.K, Abdallah.R, (2023, August), "The Impact of Social Media on the Mental Health of Adolescents and Young Adults: A Systematic Review", National Library of Medicine,</p>
            <a class="font-xs" href="https://doi.org/10.7759/cureus.42990">https://doi.org/10.7759/cureus.42990</a>
        </div>
        <div class="box-normal sideBorder margin-one">
            <p class="font-xs margin-zero-b">Eli.P, (2012, April), "The Filter Bubble", Penguin Books,</p>
            <a class="font-xs" href="https://dl.acm.org/doi/10.5555/2361740">https://dl.acm.org/doi/10.5555/2361740</a>
        </div>
        <hr class="back-dark">
        <h3>Have an Opinion about this article? Talk about it below!</h3>
        <hr class="back-dark">
      <form action="" method="post">
        <div class="form-group">
            <label class="margin-one margin-zero-l" for="username">Username:</label>
            <input required pattern=".*\S+.*" type="text" size="15" maxlength="12" class="form-control" id="username" name="name" placeholder="Enter Name">
            <label class="margin-one margin-zero-l" for="comment">Comment:</label>
            <textarea maxlength="300" rows="5" cols="30" id="comment" name="commentData" class="form-control" placeholder="What do YOU think about this topic?"></textarea>
        </div>
        <button type="submit" class="button-normal-purple text-light font-xs font-semibold" name="commentSubmit" id="rounded">Submit</button>
      </form>

        <hr class="back-dark">
        <h3>Comments:</h3>
    </div>

    <!-- COMMENT SECTION -->
    <div id="commentsBox" class="box-normal-flattop back-transparent">
    </div>

    <script>
      const comments = <?= json_encode($data->readComment()) ?>;
      comments.reverse().forEach(comment => {
        if (comment.comment != undefined && comment.username != undefined) {
        document.getElementById("commentsBox").innerHTML += `
            <div class="box-normal sideBorder margin-one">
              <p>${comment.comment}<br><br><span class="font-semibold">${comment.username}</span></p>
            </div>

            `;
          }
        });
    </script>

    <!-- FOOTER -->
    <div class="footerContainer">
      <hr class="back-dark">
      <div class="footerItems">
        <p class="textButton" onclick="showSources()">Sources</p>
        <p class="textButton" onclick="backToTop()">Back to Top</p>
        <p class="">© Lily Palmer 2026</p>
      </div>
      <div id="sources" class="align-left sources">
          <a class="textButton" href="https://api.jquery.com/">jQuery Documentation</a>
          <p></p>
          <a class="textButton padding-five-b" href="https://getbootstrap.com/">Bootstrap Documentation</a>
      </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.1.1.min.js" integrity="sha256-hVVnYaiADRTO2PzUGmuLJr8BLUSjGIZsDYGmIJLv2b8=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    <script src="scripts/script.js"></script>
  </body>

</html>