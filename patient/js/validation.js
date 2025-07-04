(function($,W,D)
{
    var JQUERY4U = {};

    JQUERY4U.UTIL =
    {
        setupFormValidation: function()
        {
            //form validation rules
            $("#cms").validate({
                rules: {
					username:
					{
						required:true,
						maxlength:25,
						
					},
					age: {
      required: true,
      number: true,
    },
					doctorname:
					{
						required:true,
						maxlength:25,
						accept: "[a-zA-Z]+",
						
					},
					password:
					{
						
						required:true,
						maxlength:25,
						
					},
					paymentmode:
					{
						
						required:true,
						maxlength:25,
						
					},
					discount:
					{
						
						required:true,
						maxlength:25,
						
					},
					time:{
						
						required:true,
						maxlength:25,
						
					},
					
						oldpassword:
						{
							required:true,
						maxlength:25,
						
						},
						newpassword:
						{
							required:true,
						maxlength:25,
						
						},
						 doctorname1:{
								required:true,
						accept: "[.-a-zA-Z]+",
						
						
					 },
												
						confirmpassword:
						{
							required:true,
						maxlength:25,
						
						},
                    firstname: {
						required: true,
						maxlength: 25,
						
						
					},
					chairno: {
						required: true,
						maxlength: 25,
						
						
					},
					
					
                    lastname: {
						required: true,
						maxlength: 25,
						
						},
						updatename:
						{
						required: true,
						maxlength: 25,
						
						},
						title:
						{
						required: true,
						maxlength: 25,
						
						},
						oldname:{
						required: true,
						maxlength: 25,
						
						},
						newname:{
						required: true,
						maxlength: 25,
					
						},
						treatmentname:{
						required: true,
						maxlength: 25,
						
						},
						medicinetype:{
						required: true,
						maxlength: 25,
						
						},
						materialname:{
						required: true,
						maxlength: 25,
						
						},
						medicinename:
						{
						required: true,
						maxlength: 25,
						
						},
						 branchcode:{
						required: true,
						maxlength: 25,
						
						
						},
					branchname:
					{
						required: true,
								
						},
						expensetype:
						{
						required: true,
						maxlength: 25,
						
						
						},
						
						 patientname:{
						required: true,
						maxlength: 25,
						accept:"[a-zA-Z.]",
						
						},
						departmentname:{
						required: true,
						maxlength: 25,
						
						},
						
						  fromdate:{
						required: true,
						
						},
						todate:{
						required: true,
						
						},
						 
						gender:{
						required: true,
												},
						religion:{
						required: true,
												},
						otherreligion:{
						required: true,
						maxlength: 25,
						
						},
						address:{
						required: true,
						maxlength: 150,
						
						},
						patientname1:
						{
						required: true,
						maxlength: 25,
						accept:"[a-zA-Z.]",
						
						},
						total:{
								required: true,
								accept: "[0-9]+",
							},
							
						address2:{
						required: true,
						maxlength: 150,
						
						},
						balance:
						{
						required: true,
						accept: "[0-9]+",
						maxlength: 12,
					
						},
						 mobileno:{
						required: true,
						accept: "[0-9]+",
						maxlength: 12,
					
						},
						pincode:{
						required: true,
						accept: "[0-9]+",
						maxlength: 12,
					
						},
						clinicno:
						{
							required: true,
						maxlength: 12,
					
						},
						city:
						{
						required: true,
						maxlength: 25,
					
						},
							
						registerno:
						{
							required: true,
							maxlenght:12,
						},
						 role:{
						required: true,
						
						},
						  clinicname:{
						required: true,
						maxlength: 25,
						
						},
						course:{
						required: true,
						maxlength: 25,
						},
						
						 telno:{
							 required: true,
						accept: "[0-9]+",
						maxlength: 12,
			
						},
						subject:{
						required: true,
						maxlength: 25,
						
						},
						clinicfind:
						{
						required: true,
						maxlength: 25,
						
						},
						bannerimage:
						{
						 required: true,
                        
                    },
					to:{
						 required: true,
                        
                    },
					from:{
						 required: true,
                        
                    },
					amount:{
						 required: true,
                        
                    },
					
					date:{
						required: true,
						maxlength: 25,
						},
						dob:{
						required: true,
						maxlength: 25,
						},
						timing:{
						required: true,
						},
					
                    email: {
                        required: true,
                        email: true,
						message:
						{
							required:"Plz enter valid email id",
						},
						   },
					email1: {
                        required: true,
                        email: true
                    },
					
					labname:
					{
						required: true,
						maxlength: 25,
						
						},
						mess:
						{
						required: true,
						maxlength: 25,
						
						},
						labname1:
					{
						required: true,
						maxlength: 25,
						
						},
						days:
						{
							required: true,
						},
							
                    desc: {
                        required: true,
						maxlength: 300,
					 
                    },
					fileatt: "required",
                    
                },
                messages: {
					username:{
						 required:"Plz enter your username",
					maxlength:"Your username must be less than 25 characters",
					 },
					 title:{
						 required:"Plz enter your remainder title",
					maxlength:"Your username must be less than 25 characters",
					 },
					 doctorname:{
						  required:"Plz select your  doctorname",
					maxlength:"Your  doctorname must be less than 25 characters",
					 },
							 doctorname1:{
						  required:"Plz enter your  doctorname",
					maxlength:"Your  doctorname must be less than 25 characters",
					 },			 
					 
				amount:{
						  required:"Plz enter your amount",
					
					 },
					 mess:{
						  required:"Plz enter your message",
					
					 },
					 total:{
						  required:"Plz enter your  total amount",
					
					 },
					 time:{
						  required:"Plz select your  time",
									 },
								
								chairno:{
						  required:"Plz select your  time",
									 },
					balance:
					 {
						  required:"Plz enter your  balance",
				 },
					 paymentmode:{
						  required:"Plz select your paymentmode",
					 },
					 discount:
					 {
						  required:"Plz select your discount",
					 },
					 course:{
						  required:"Plz select your treatment name",
					maxlength:"Your  total amount must be less than 25 characters",
					 },
					 
						 date:
						 {
							 required:"Plz select your  date",
				
					 },
					 to: {
							 required:"Plz select your  date",
				
					 },
					 
						 dob:
						 {
							 required:"Plz select your  date of birth",
					
					 },
					 password:{
						  required:"Plz enter your password",
				
					 maxlength:"Your password must be less than 25 characters",
					 },
					 bannerimage:{
						 required:"Plz select your  Image",
										 },
						 
					 oldpassword:{
						  required:"Plz enter your oldpassword",
					
					 maxlength:"Your oldpassword must be less than 25 characters",
					 },
					 clinicfind:{
						 required:"Plz enter your clinic name",
					
					 maxlength:"Your clinic name must be less than 25 characters",
					 },
						 
					newpassword:{
						  required:"Plz enter your newpassword",
					 maxlength:"Your newpassword must be less than 25 characters",
					 },
					 confirmpassword:{
						  required:"Plz enter your confirmpassword",
					
					 maxlength:"Your confirmpassword must be less than 25 characters",
					 },
					 
					subject:{
					 required:"Plz enter your subject",
					
					 maxlength:"Your subject must be less than 25 characters",
					 
					},
					labname:{
					 required:"Plz select your labname",
					
					 maxlength:"Your labname must be less than 25 characters",
					 
					},
					labname1:{
					 required:"Plz enter your labname",
					
					 maxlength:"Your labname must be less than 25 characters",
					 
					},
					expensetype:
					{
					 required:"Plz enter your expensetypename",
					 
					 maxlength:"Your expensetypename must be less than 25 characters",
					 
					},
                    firstname: {
					 required:"Plz enter your firstname",
					
					 maxlength:"Your firstname must be less than 25 characters",
					 
					},
					patientname1:{
					 required:"Plz select your patientname",
						 
					},
					from:{
					 required:"Plz enter your email id",
					
					 				},
									to:{
					                 required:"Plz enter your recipient email id",
					
					 				},
					
                    lastname: {
					 required:"Plz enter your lastname",
					
					 maxlength:"Your Lastname must be less than 25 characters",
					},
					updatename:
					 {
					 required:"Plz enter your updatename",
					  
					 maxlength:"Your updatename must be less than 25 characters",
					},
					oldname:
					 {
					 required:"Plz enter your oldname",
					
					 maxlength:"Your oldname must be less than 25 characters",
					},
					newname:{
					 required:"Plz enter your newname",
					 maxlength:"Your newname must be less than 25 characters",
					},
					treatmentname:{
					 required:"Plz enter your treatmentname",
			
					 maxlength:"Your treatmentname must be less than 25 characters",
					},	
					timing:
					{
					 required:"Plz select your timing",
										
					},	
					days:
					{
						required:"Plz enter days",
					},
					medicinetype:{
					 required:"Plz select your medicine type",
					
					 maxlength:"Your medicine type must be less than 25 characters",
					},	
					materialname:{
					 required:"Plz enter your material name",
					
					 maxlength:"Your material name must be less than 25 characters",
					},	
					medicinename:{
					 required:"Plz enter your medicine name",
					
					 
					},	
                   branchcode:
				   {
					 required:"Plz enter your branchcode",
					
					 maxlength:"Your branchcode must be less than 25 characters",
				   },
				   branchname:
				   {
					 required:"Plz enter your branchname",
									   },
				 
				   patientname: {
					 required:"Plz enter your patientname",
									 
				   },
				   departmentname:{
					 required:"Plz enter your departmentname",
					 
					 maxlength:"Your departmentname must be less than 25 characters",
				   },
				 
				   fromdate:{
					 required:"Plz enter your starting Date"
					
				   },
				   todate:{
					 required:"Plz enter your ending Date"
					
				   },
				   
				   age: {
					 required:"Plz enter your  age",
					 },
				   gender:{
					 required:"Plz select your gender",
					 				   },
				   religion:{
					 required:"Plz select your  religion",
									   },
				   otherreligion:{
					 required:"Plz enter your  otherreligion",
					
					 maxlength:"Your otherreligion must be less than 25 characters",
				   },
				   address:{
					 required:"Plz enter your  address",
					
					 maxlength:"Your  address must be less than 25 characters",
				   },
				   address2:{
					 required:"Plz enter your  address",
					
					 maxlength:"Your  address must be less than 25 characters",
				   },
				   mobileno:{
					 required:"Plz enter your mobileno",
					 
					 maxlength:"Your mobileno must be less than 12 numbers",
				   },
				   pincode:{
					 required:"Plz enter your pincode",
					 
					 maxlength:"Your mobileno must be less than 12 numbers",
				   },
				   telno:{
					 required:"Plz enter your telno",
					
					 maxlength:"Your telno must be less than 12 numbers",
				   },
				   registerno:
				   {
					 required:"Plz enter your registerno",
					
					 maxlength:"Your registerno must be less than 12 numbers",
				   },
				   role:
				   {
					 required:"Plz select your role",
				   },
				   clinicname:
				   {
					  required:"Plz enter your clinicname",
				
					 maxlength:"Your clinicname must be less than 25 characters",
				   },
				   clinicno:
				   {
					    required:"Plz enter your clinicno",
					    maxlength:"Your registerno must be less than 12 numbers",
				   },
				   city:
				   {
					  required:"Plz enter your city",
					
					 maxlength:"Your clinicname must be less than 25 characters",
				   },
                    email:
					{
						 required:"Plz enter email address",
					},
					// email1: "Plz enter a valid email address",
					 desc: {
					 required:"Plz Enter Your Queries",
					 
					 maxlength:"Your Lastname must be less than 400 characters",
					},
                },
                submitHandler: function(form) {
                    form.submit();
                }
            });
        }
    }

    //when the dom has loaded setup form validation rules
    $(D).ready(function($) {
        JQUERY4U.UTIL.setupFormValidation();
    });

})(jQuery, window, document);