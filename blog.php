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
        <h2>The Story so far:</h2>
        <p>In recent years, social media has become a central area for the younger generation to engage in a large variety of information, which has had significant impacts on their beliefs, sexualities, identities and behaviours. This article aims to use interview data to find the truth of the impacts this has on our children, and their generation. By analyzing interview data provided by Rachel Besharat Mann on the younger generation's engagement with social media, interesting connections can be made on how the two interact.</p>
        <p>Whilst social media platforms are advertised as primarily social spaces, over half of young adults reported that social media was their primary source of news (Walker and Matsa, 2021). The reasons for this are evident - primary news sources such as the BBC are no longer as trusted by the general population (Paul Glynn, 2026), with trust falling to 37% in the news as of 2025, and with more than half stating that they get their news from third-party sources like social media or video networks. Despite this, confidence in social media is reported to only be at around 22%. This begs the question - if people don't trust social media, why are they turning to it for their news sources?</p>
        <hr class="back-dark">
        <div class="box- align-center">
            <iframe class="embedVideo" src="https://www.youtube.com/embed/Vzbz--aPQLE?si=SKmcC8z3_ite5QUq" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
        <p>This video highlights just a few of the issues teens deal with when using social media, and some of the reasons it is used, and some of the good and bad it brings. Bringing digital literacy programs to the younger generation like is stated (11:33) could potentially help with the issue the public is seeing with the current generation.</p>
        <hr class="back-dark">
        <h2 class="margin-one-t">The study:</h2>
        <p>Considering how young users consistently struggle to find credible information whilst relying on social media as their primary source of truth, questions have arisen on media literacy and how the younger generation critically evaluates the information provided. Hence, the study conducted sought to understand how young people use social media for information collection, and to address how they view social media, the role it plays and how social media helps them better understand themselves and engage with others.</p>
        <p>The study drew upon a dataset of younger children through to adults (14 - 20 years), talking with each, conducting think-aloud activities followed by debriefs and follow-up questions about social media usage, behaviours and experiences.</p>
        <hr class="back-dark">
        <h2>What were the results of the study?</h2>
        <p>The data in the study showed a highly complex relationship between the younger generation and social media, with a clear tension between the two, likely because of the stigma surrounding youth in regard to social media in the first place. They were keenly aware of these negative perceptions adults had of them, and it was concluded that this may of had an impact on the study as "participants seemed to enact a distance between themselves and the platforms." (Rachel Besharat Mann, 2025). The participants made a large number of comments about how poor the content quality was in social media, and stated that in fact, they do turn to traditional news outlets. The results revealed that the youth did want to move away from social media, but found that many still struggle to do so.</p>
        <p>Mack, a participant of the study, stated the following:</p>
        <div class="back-dark margin-five text-light font-bold border-radius" style="padding: 3%">
            <p>"It's like brain rot. I feel like there's just so much like random stuff on the internet that doesn't need to be in my brain that occupies space. I'll be quoting TikTok stuff. And half the time people don't even know what I'm saying. And so why is this something that I think about? My concern with social media is that it's really all a waste of time, and there's more productive things I could do. But it's also, do I want to read a book? I'll just go on TikTok. So it's a lazy cop out but it fills the time."</p>
        </div>
        <p>Most of the participants seemed to consider social media usage wasteful, even after recognising the potential benefits, but did acknowledge the "need" to be on social media in order to keep in contact with friends and understand societal norms. They knew that social media usage clearly had potential issues in regards to their mental health, but still choose to consume social media. However, this is not the only view of social media that the participants had - there was a lot of pushback on the negative effects, with many stating that it helped them stay connected with others, improved their bond, and share time together outside of education with a greater ease.</p>
        <p>When it came to news and political information, several of the participants had mixed opinion - some considered participation in regards to activism on social platforms to be performative, but others considered the benefits of posting about important topics. Many considered the intense language often used caused them to want to avoid such content however, such as Belle here:</p>
        <div class="back-dark margin-five text-light font-bold border-radius" style="padding: 3%">
            <p>"I think it's [social media] definitely … motivating me to speak out against certain issues, but at the same time, I feel like some of the bigger, more global issues, things can get really heated sometimes. And so, I think for me, I just choose to sort of stay away from that."</p>
        </div>
        <p>From the data, it seems that there is still a variety of opinions when it comes to social media, with many youths struggling to navigate through it on a daily basis. This social illiteracy caused by social media is causing unneeded stress of course, but also has had benefits, such as participants noting that they were exposed to many different political and social movements, which helped the youths to refine and challenge their own views.</p>
        <hr class="back-dark">
        <h2>What is still unknown?</h2>
        <p>There is so much that is still unknown with regard to social media usage, and the only way to know with greater accuracy is to further examine the relationship between the younger generation and social media. The long-term effects social media will have on the generation are unknown, and concerns have been raised about the issues on mental health, attention, social and sleep habits.</p>
        <hr class="back-dark">
        <div class="box- align-center">
            <iframe class="embedVideo" src="https://www.youtube.com/embed/Czg_9C7gw0o?si=Y9_pDu2fk2LPV0RY" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
        <p>This video helps to cover some of those issues, but there are still too many unknowns - it is clear that social media has both positive and negative impacts, and there is no clear solution.</p>
        <hr class="back-dark">
        <h2>Concluding thoughts, a brighter future, or disaster on the horizon?</h2>
        <p>Ultimately, social media usage and harm remains divided. Social media facilitates fast access to information, social access to friends and family and a form of entertainment. There are large concerns around the algorithms in social media, especially with the concept of users being pushed into certain "bubbles" or "echo chambers", which increases confirmation bias (Pariser 2011). Supporting students to develop their literacy in regards to social media could provide a solid foundation for individuals, as whilst young people recognise the flaws of social media information, there was an ongoing trend not to evaluate the credibility of the source.</p>
        <p>Addressing the skills needed and better supporting the younger generation should be a crucial responsibility of the future generation - we need to be the ones to bridge the gap, it isn't their fault. Algorithms that are designed to diminish critical thinking are the problem, and instead of blaming the younger generation, we should be helping them towards a better tomorrow.</p>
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
              <p>${comment.comment}<br><br><span class="font-semibold">${comment.username}</span></p>
            </div>
            <div class="box-normal sideBorder margin-one">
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
          <a class="textButton" href="https://www.jstor.org/stable/resrep63516?seq=1">Mason Walker & Katerina Eva Matsa, "News Consumption Across Social Media in 2021", September 2021</a>
          <p></p>
          <a class="textButton" href="https://dl.acm.org/doi/10.5555/2361740">Eli Pariser, "The Filter Bubble", Penguin Books, April 2012</a>
          <p></p>
          <a class="textButton" href="https://www.bbc.co.uk/news/articles/cvgq1py92eko">Paul Glynn, "Trust in news hits a new low, research suggests", BBC News, June 2026</a>
          <p></p>
          <a class="textButton" href="https://doi.org/10.1002/jaal.70028">Rachel Besharat Mann, "Navigating Digital Realities", December 2025</a>
          <p></p>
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