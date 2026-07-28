<!-- Author: Brian Wardwell
	Last Edited: 05/17/2016
    Title: academpics.php -->

    
	<!--Header Include-->
	<?php include("includes/header.php"); ?>

	<script type="text/javascript" src="js/jquery-1.11.2.min.js"></script>
		<script type="text/javascript">
		$(document).ready(function() {
			$('.module article').hide();
			$('.module-content').click(function() {
				var $this = $(this).closest('section').find('article');
			$('.module article').not($this).slideUp();
				$this.slideToggle('fast');
		});

	});
	</script>
	<style>
		.courses {
			margin-left: 20px;
			margin-right: 20px;
			text-align: center;
			margin-bottom: 200px;
		}
		.showhide {
			border: solid 1px black;
			auto;
			cursor: pointer;
			overflow: hidden;
			background-color: rgba(255,255,255,0.25);
			font-size: 1em;
		}
		.courses button {
			font-size: 1.4em;
			background-color: white;
			padding: 5px;
			margin: 5px;
		}
		.courses button:hover {
			cursor: pointer;
			background-color: black;
			color: white;
		}
		.semester {
			background-color: #5d5c58;
			color: white;
			1.1em;
		}
		.marker {
			background-color: #292927;
			color: white;
		}
	</style>

	<div id="container">
		<div class="courses">
        	<h1>Academics</h1>
            <h2>(Coursework)</h2>
				<p>Click course title to show/hide details</p>
			<h2 class="marker">Web Development AAS, Minnesota State Community and Technical College</h2>
		
        	<!-- Start of Spring 2013 semester section--->
			<h2 class="semester">Spring 2013</h2>
 
			<section class="module btn tile3" type="button">
				<div class="module-content">
					<h3 class="showhide">Adobe Photoshop</h3>
				</div>
				<article>
					<p>Although I began using Photoshop in 2005, the Adobe Photoshop course (using Creative Suite 6) enhanced and built on this previous experience. Teaching non-destructive ways of editing such as layer masks, clipping masks as well as structuring in anchor points and other tools. Photoshop composites, retouching very old photographs, designing and applying advertisements, movie posters, drawing over existing photographs, and many other things were covered in this course. More information on <a class="outlink" href="http://www.adobe.com/products/photoshop.html" title="Adobe Photoshop CC" target="_blank"> Adobe Photoshop</a> (now marketted as "Creative Cloud"). </p>
				<form action="photoshop-gallery.php">
    				<input class="gallerybutton" type="submit" value="View Photoshop Gallery">
				</form>
				</article>
			</section>
	
            <section class="module btn tile3" type="button">
                <div class="module-content">
                    <h3 class="showhide">Foundations of Web Development</h3>
                </div>
                <article>
					<p>Foundations Of Web Development introduced design concepts, the foundation and purpose of having best practices, the purpose of templating, communicating with clients. This course also introduced wireframing, sitemapping, and other beginning processes. ODesk's <a class="outlink" href="https://www.odesk.com/blog/2014/03/web-development-101-web-developer/" title="ODesk.com Web Development 101" target="_blank"> Web Development 101</a> explains deeper.</p>
				</article>
			</section>
		
            <section class="module btn tile3" type="button">
                <div class="module-content">
                    <h3 class="showhide">HTML</h3>
                </div>
                <article>
                    <p>The HTML introduced markup language with teaching HTML5 structuring. This introduced how to start a document, different levels of tags, how to create forms, tables, and other object structures. Towards the end of this course, an introduction of Cascading Style Sheets (CSS) was introduced. Standards for both HTML and CSS are governed by the <a class="outlink" href="http://www.w3.org/" title="W3C" target="_blank">World Wide Web Consortium</a>, W3C. </p>
                </article>
            </section>
		
		<h2 class="semester">Summer 2013</h2>
        <!-- Start of Summer 2013 semester section--->
		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">General Psychology</h3>
			</div>
			<article>
				<p>General Psychology taught all beginning areas of psychology including the different fields of psychology, an introduction to developmental psychology, perception, memory, consciousness, biology, substances, as well as other areas and topics.</p>
			</article>
		</section>

		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">College Writing</h3>
			</div>
			<article>
				<p>College Writing was a college course based on writing longer papers, the different types and purposes of papers and long essays. </p>
			</article>
		</section>
		
		<h2 class="semester">Fall 2013</h2>
		<!-- Start of Fall 2013 semester section--->
		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Adobe Dreamweaver</h3>
			</div>
			<article>
				<p>From the old Web Development AAS program, Adobe Dreamweaver taught ways to utilize powerful features in Adobe's IDE. This tool gave the opportunity to work with JavaScript some, by use of wizards and builders, before having personal experience with the language. The course also utilized CSS and HTML as sites were built for topics ranging from a restaurant menu site to a local sports team. An overview of <a class="outlink" href="http://www.adobe.com/products/dreamweaver.html" title="Adobe Dreamweaver CC" target="_blank"> Dreamweaver</a> and what it does can be found from Adobe.</p>
			</article>
		</section>
		
		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Hands On Programming</h3>
			</div>
			<article>
				<p>Using LEGO's Minstorms NXT robot and software, Hands-On Programming not only introduced programming logic, concepts, structures (such as loops), but also the world of robotics. While building and modifying (physically) the robot itself, we were able to program the NXT robot to follow courses and perform certain tasks such as turn 180 degrees when touching a wall. More information can be found on LEGO Mindstorm's <a class="outlink" href="http://www.lego.com/en-us/mindstorms/learn-to-program" title="Lego Mindstorms NXT Robotics">"Learn To Program"</a> page. </p>
			</article>
		</section>

		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Adobe Flash</h3>
			</div>
			<article>
				<p>Although Flash usage is currently on a declining trend lately, the Adobe Flash (using <a class="outlink" href="http://www.adobe.com/products/flash.html" title="Adobe Flash Professional CC" target="_blank">Flash Professional</a> CS6) course was beneficial. As it teaches media animation, with help from the software and ActionScript programming, it also teaches on keyframes, mouse events, how to loop animations, and beyond. Among assignments was a gopher race game, "click and play" video windows, and more. </p>
							<form action="flash-gallery.php">
    <input class="gallerybutton" type="submit" value="View Flash Gallery">
</form>
			</article>
		</section>
		
		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Cascading Style Sheets</h3>
			</div>
			<article>
				<p>Where HTML is the structure of a webpage, Cascading Style Sheets (CSS) is the style. This course taught CSS3 styling language including selectors, classes, IDs, various properties, keyframe animations, and many other styling techniques. <a class="outlink" href="http://www.csszengarden.com/" title="CSS Zen Garden" target="_blank">CSS Zen Garden</a> has a great website showing the powerful things CSS can do.</p>
							<form action="css-gallery.php">
    <input class="gallerybutton" type="submit" value="View CSS Gallery">
</form>
			</article>
		</section>

		<h2 class="semester">Spring 2014</h2><!--- Spring 2014 --->
		<!-- Start of Spring 2014 semester section--->
		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Introduction to Programming and Scripting (Python)</h3>
			</div>
			<article>
				<p>My first class from the <strong>Computer Programming AAS</strong> was <em>Introduction to Programming and Scripting</em> which taught the server-side, object-oriented language of <em>Python</em>. This course taught writing Python for software, not the Web specifically, in form of designing software to calculate payroll, accepting and processing user input, and so on. It started by explaining binary before moving into various programming repetition structures, decision making structures, how to read and process files, and so on. Python.org has a great <a class="outlink" href="https://www.python.org/about/" title="Python.org | About Python" target="_blank">About Python</a> page.</p>
			</article>
		</section>
		
		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">JavaScript</h3>
			</div>
			<article>
				<p>JavaScript, <em>not related to Java</em>, introduced web scripting and programming in form of working with various programming structures, case decisions, and introduced JavaScript libraries and frameworks. This course also taught about non-intrusive, best practices while programming/scripting in JavaScript. Programs were usually written as "event based", such as being triggered by a mouse click. JavaScript's most popular library, jQuery, was also introduced. </p>
			</article>
		</section>
		
		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Interface Design (User Interface Design)</h3>
			</div>
			<article>
				<p>While the new <a class="outlink" href="https://www.minnesota.edu/programs_majors.php?prog_code=325#/" title="MSCTC | Web Development AAS" target="_blank"> Web Development AAS</a> lists this class as <em>User Interface Design</em>, the course is essentially with the same concept. This course taught the fundamentals in optimizing the interface design for the user. Commonly conused with User Experience (UX) Design, UI focuses on the specific interaction with the user such as menus and other functionality such as to show the user what page they are on by using visual cues. The project I worked on was a fictional cyber-safety website.</p>
			</article>
		</section>
		
		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Introductory Algebra</h3>
			</div>
			<article>
				<p>A developmental course in Intro to Algebra.</p>
			</article>
		</section>
		
		<h2 class="semester">Fall 2014</h2>
        <!-- Start of Fall 2014 semester section--->
		
		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">PHP/MySQL</h3>
			</div>
			<article>
				<p>PHP/MySQL introduced server-side functionality, PHP, and interacting with databases, via MySQL. <a class="outlink" href="http://php.net/" title="PHP Home" target="_blank">PHP</a> is an object-oriented language commonly used in modern web applications. PHP, a server-side language, was tought as well as lessons in algorithms, more specific pseudocode, and processing of files and variables outside of the PHP program itself. <a class="outlink" href="https://www.mysql.com/" title="MySQL Home" target="_blank">MySQL</a> is a relational database system (RDBS) using SQL ("Structured Query Language"). This allows interaction examples such as storing, updating, removing, and adding records to a database.</p>
			</article>
		</section>
		
		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Microcomputer Databases</h3>
			</div>
			<article>
				<p>Another course in the Computer Programming AAS, this was essentially an introduction to <em>Database Management</em>, using Microsoft Access to teach concepts and structure.</p> Microcomputer Databases worked with various database objects including creating and managing forms, queries, tables, and reports. Early database concepts, such as primay keys, and an introduction of SQL was used.
			</article>
		</section>
		
		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Web Applications I</h3>
			</div>
			<article>
				<p>The purpose of both <em>Web Applications</em> courses is to allow students to become familiar and work with many different web technologies, often more than one within the same assignment. <em>Web Applications I</em> went deeper into JavaScript libraries/frameworks, such as jQuery and using Moustache.js for JavaScript templating. Knockout.js, as well as Angular.js, also being used for data binding concepts. Also taught in this course were techniques such as pagination, HTML email templates, Application Programming Interfaces (APIs), and more.</p>
			</article>
		</section>
		
		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Content Management Systems</h3>
			</div>
			<article>
				<p>Content Management Systems (CMSs) are becoming more useful as they prove that certain web applications and websites can be developed more rapidly and also sometimes allowing the client to update the website themselves. The most popular, Wordpress is a powerful CMS that is downloaded and ran on a server. The software, at <a class="outlink" href="https://wordpress.org/" title="Wordpress.org" target="_blank"> Wordpress.org</a> and not to be confused with the online blog engine similar to <a class="outlink" href="https://www.blogger.com" title="Blogger" target="_blank">Blogger</a> or <a class="outlink" href="https://www.tumblr.com" title="Tumblr" target="_blank">Tumblr</a> at <a class="outlink" href="https://wordpress.com/" title="Wordpress.com" target="_blank">Wordpress.com</a>. Other commonly used CMS software includes <a class="outlink" href="http://www.joomla.org/" title="Joomla!" target="_blank">Joomla!</a>, <a class="outlink" href="https://www.drupal.org/" title="Drupal" target="_blank">Drupal</a> for blogs as well as company websites. CMS systems also extend to other areas such as the electronic commerce specific <a class="outlink" href="http://www.opencart.com/" title="OpenCart E-Commerce CMS" target="_blank">OpenCart</a>. Most of these CMS systems use PHP for their server-side functionality. My music blog, <a class="outlink" href="http://musicbytes.us/" title="MusicBytes music blog" target="_blank">MusicBytes</a>, started its development as one of the projects in this course.</p>
			</article>
		</section>
		
		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Electronic Commerce</h3>
			</div>
			<article>
				<p><strong>Electronic Commerce</strong> served as a collective course on business and marketing concepts, in standard business but especially in e-business and e-marketing. Working through case studies, assignments were to analyze business processes and best pratices and learn from past mistakes and successes of companies conducting any kind of business on the Internet. These types of business processes included online shopping, financial institutions, and beyond. Concepts such as stakeholders, business models, and other fundamentals were taught in this course as well as security practices.</p>
			</article>
		</section>
		
		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Interpersonal Communication</h3>
			</div>
			<article>
				<p><strong>Interpersonal Communications</strong>, fairly self-explanatory, taught techniques on how to create, continue and end more effective communications between any types of people in any type of relationship. Techniques within intercultural relationships were taught, as well as standard relationships and communicating with clients. This course also taught techniques to better read nonverbal behaviors, such as body language, and how to be a mindful listener.</p>
			</article>
		</section>
		
		<h2 class="semester">Spring 2015</h2>
        <!-- Start of Spring 2015 semester section--->
		
		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Web Applications II</h3>
			</div>
			<article>
				<p>The purpose of the series of Web Applications courses is to experiment and become familiar with many different web technologies, rather than a singular focus. <strong>Web Applications II</strong> introduced Git, UNIX/command line programming, and running a server with Node.js on a virtual machine. This course also began work with asynchronous programming using AJAX and JSON.</p>
			</article>
		</section>
		
		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Search Engine Optimization</h3>
			</div>
			<article>
				<p><strong>Search Engine Optimization</strong> (commonly referred to as <strong>SEO</strong>) includes technique to optimize websites for better rankings in major search enginges such as Google, Bing, and Yahoo. It also includes other search engines such as Russia's <a class="outlink" href="https://www.yandex.com/" title="Yandex" target="_blank">Yandex</a>. This course also worked with Google's <a class="outlink" href="https://www.google.com/adwords/" title="Google AdWords" target="_blank">AdWords</a>, SEO Book's <a class="outlink" href="http://tools.seobook.com/keyword-tools/" title="SEO Book Keyword Tool" target="_blank">Keyword Tool</a>, optimizing <a class="outlink" href="https://plus.google.com/local" title="Google+ Local">Google+ Local</a> and <a class="outlink" href="https://twitter.com/search-home" title="Twitter Search" target="_blank">Twitter Search</a>. The need for privacy policies, optimizing for multiple browsers, images for various image search engines, and Google's new <a class="outlink" href="https://support.google.com/adwords/answer/2454010?hl=en" title="Google Quality Score"> Quality Score</a>. Focus was not only on free SEO campaigns and organic search results but also "Pay-Per-Click" (PPC) and Google <a class="outlink" href="http://www.google.com/adsense/start/" title="Google AdSense" target="_blank">AdSense</a>. Reporting, monitoring, and analyzing traffic with various tools including <a class="outlink" href="www.google.com/analytics/" title="Google Analytics">Google Analytics</a> and Bing's <a class="outlink" href="http://www.bing.com/toolbox/seo-analyzer" title="Bing's SEO Analyzer Tool" target="_blank">SEO Analyzer Tool</a> were also focused on.</p>
			</article>
		</section>
		
		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Web Projects</h3>
			</div>
			<article>
				<p><strong>Web Projects</strong> covered the Interactive Project Management. Covering topics from different team members and their roles to development stages and processes as well as recommended types of documents to keep projects organized and efficient. Also covered were how to present deliverables to and communicate with the client. This course also covered the differences between Waterfall and Agile project management.</p>
			</article>
		</section>
		
		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Professional and Technical Writing</h3>
			</div>
			<article>
				<p><strong>Professional and Technical Writing</strong> demonstrated proper techniques for reader centered writing of resumes, memorandums, reports, proposals, and group brochure project. Techniques included keeping the reader in focus on what to include, or not include, in particular documents.</p>
			</article>
		</section>
		
		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Web Portfolio</h3>
			</div>
			<article>
				<p>Throughout the <a class="outlink" href="https://www.minnesota.edu/programs_majors.php?prog_code=325#/" title="Web Development AAS" target="_blank">Web Development AAS</a> program, ongoing work on a portfolio has been part of the progression. <strong>Web Portfolio</strong> prepares students for graduation by allowing studying of actual profile designs and modifications. Also part of the course are topics that prepare for the work environment and career environment for Web Developers.</p>
			</article>
		</section>
		
		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">User Experience Design</h3>
			</div>
			<article>
				<p>Where User Interface Design mainly focused on interaction, <strong>User Experience Design</strong> focused and instructed on everything that results on impact of how the user feels about the experience. Techniques include making things simpler, more efficient, design processes in everything as a whole. User Experience Design not only has roots in technology but also in psychology, sociology, and other liberal areas of expertise.</p>
			</article>
		</section>
		
		<h2 class="semester">Summer 2015</h2>
		<!-- Start of Summer 2015 semester section--->
		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Ethics</h3>
			</div>
			<article>
				<p>This course is an introduction to the topic of <strong>Ethics</strong>. It will examine how to make ethical decisions and understand ethical issues such as racism and censorship.</p>
			</article>
		</section>
		
        <section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Informatics</h3>
			</div>
			<article>
				<p>From <a class="outlink" href="http://www.minnesota.edu/" title="Minnesota State Community and Technical College" target="_blank">MSCTC</a>: "This course explores how data is gathered and analyzed and how it can be applied to information technology solutions to maximize the benefits of data analysis, including increases in the efficiency and productivity of information systems. Students will explore the social, ethical and personal implications of implementing information technologies and how information processes can impact business on a local and global level."</p>
			</article>
		</section>
		<h2 class="marker">Completed: Web Development AAS, Minnesota State Community and Technical College</h2>
		<h2 class="marker">Web Application Programming, Certificate, Southeast Technical College - Red Wing, MN</h2>

		<!--Start of SOUTHEAST TECHNICAL COLLEGE-->
		<h2 class="semester">Fall 2015</h2>
		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Introduction to Visual Basic.Net</h3>
			</div>
			<article>
				<p>From <a class="outlink" href="http://www.southeastmn.edu/" title="Southeast Technical College, Minnesota" target="_blank">Southeast Technical College</a>: This course introduces Microsoft Visual Basic .Net
					and .Net framework programming basics. Includes: form layout, event-driven Windows programming concepts, variables/data types, objects and properties, user-define sub-procedures, and more.</p>
			</article>
		</section>

		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Web Animation</h3>
			</div>
			<article>
				<p>From <a class="outlink" href="http://www.southeastmn.edu/" title="Southeast Technical College, Minnesota" target="_blank">Southeast Technical College</a>: This course uses Adobe Flash, Microsoft
				Silverlight, HTML5 Canvases, and other interfaces to create graphic animation. The course also includes vector graphics, transformations, triggers, and user interaction.</p>
			</article>
		</section>

		<section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Web Design with Microsoft Expression Web</h3>
			</div>
			<article>
				<p>From <a class="outlink" href="http://www.southeastmn.edu/" title="Southeast Technical College, Minnesota" target="_blank">Southeast Technical College</a>: Common HTML/CSS web design and formatting using 
					Microsoft Expression Web software.</p>
			</article>
		</section>
        
        <section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Introduction to Graphic Design</h3>
			</div>
			<article>
				<p>From <a class="outlink" href="http://www.southeastmn.edu/" title="Southeast Technical College, Minnesota" target="_blank">Southeast Technical College</a>: The course will focus on fundamental design 
					concepts and historical design styles relating to text and image interaction. Students will develop various types of graphic designs to include typography, color, illustration, symbols, 
					and photography using Adobe InDesign and Photoshop.</p>
			</article>
		</section>

		        <section class="module btn tile3" type="button">
			<div class="module-content">
				<h3 class="showhide">Networking Fundamentals (Unconfirmed)</h3>
			</div>
			<article>
				<p>From <a class="outlink" href="http://www.southeastmn.edu/" title="Southeast Technical College, Minnesota" target="_blank">Southeast Technical College</a>: This course will explore the history of TCP/IP. 
					Students will learn the components and functionality of TCP/IP by studying the OSI Model, the TCP/IP stack model and its role in communicating across a network. The student will become 
					familiar with basic and advanced IP addressing, as well as TCP/IP routing. Additional emphasis will be placed on the utilization of TCP/IP tools (TFTP, Ping, Telnet, etc.) Students will 
					be required to calculate IP subnetting for various network scenarios.</p>
			</article>
		</section>
		</div><!-- end of .courses -->
	</div><!--- end of .container--->


	<!--Footer Include-->
	<?php include("includes/footer.php"); ?>


	