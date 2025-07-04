(function($,W,D)
{
    var JQUERY4U = {};

    JQUERY4U.UTIL =
    {
        setupFormValidation: function()
        {
           
            $("#cms").validate({
                rules: {
					username:
					{
						required:true,
						maxlength:25,
						
						
					},
					doctorname:
					{
						required:true,
						maxlength:25,
						
					},
					password:
					{
						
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
												
						confirmpassword:
						{
							required:true,
						maxlength:25,
					},
                    firstname: {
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
						
						},
						departmentname:{
						required: true,
						maxlength: 25,
						
						},
						dob:{
						required: true,
						
						},
						  fromdate:{
						required: true,
						
						},
						todate:{
						required: true,
						
						},
						 age:{
						required: true,
						maxlength: 10,
						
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
						address2:{
						required: true,
						maxlength: 150,
						
						},
						 mobileno:{
						required: true,
						maxlength: 12,
						accept: "[0-9]+",
					
						},
						pincode:{
						required: true,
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
						 telno:{
						required: true,
						maxlength: 12,
			
						},
						subject:{
						required: true,
						maxlength: 25,
					
						},
					
                    email: {
                        required: true,
                        email: true
                    },
					email1: {
                        required: true,
                        email: true
                    },
					message:
					{
						required: true,
					},
                    desc: {
                        required: true,
						maxlength: 300,
						minlength: 100,
                        
                    },
					fileatt: "required",
                    
                },
                messages: {
					username:{
						 required:"Please enter your username",
					  maxlength:"Your username must be less than 25 characters",
					 },
					 password:{
						  required:"Please enter your password",
					  maxlength:"Your password must be less than 25 characters",
					 },
					 oldpassword:{
						  required:"Please enter your oldpassword",
					 maxlength:"Your oldpassword must be less than 25 characters",
					 },
					newpassword:{
						  required:"Please enter your newpassword",
					 maxlength:"Your newpassword must be less than 25 characters",
					 },
					 confirmpassword:{
						  required:"Please enter your confirmpassword",
				 maxlength:"Your confirmpassword must be less than 25 characters",
					 },
					 doctorname:{
					 required:"Please enter your firstname",
					maxlength:"Your doctorname must be less than 25 characters",
					 },
					subject:{
					 required:"Please enter your subject",
				 maxlength:"Your subject must be less than 25 characters",
					 },
					expensetype:
					{
					 required:"Please enter your expensetypename",
					 maxlength:"Your expensetypename must be less than 25 characters",
					 },
                    firstname: {
					 required:"Please enter your firstname",
					maxlength:"Your firstname must be less than 25 characters",
					 },
                    lastname: {
					 required:"Please enter your lastname",
					maxlength:"Your Lastname must be less than 25 characters",
					},
					updatename:
					 {
					 required:"Please enter your updatename",
					maxlength:"Your updatename must be less than 25 characters",
					},
					oldname:
					 {
					 required:"Please enter your oldname",
					 maxlength:"Your oldname must be less than 25 characters",
					},
					newname:{
					 required:"Please enter your newname",
					maxlength:"Your newname must be less than 25 characters",
					},
					treatmentname:{
					 required:"Please enter your newname",
					maxlength:"Your treatmentname must be less than 25 characters",
					},	
					medicinetype:{
					 required:"Please enter your newname",
					 maxlength:"Your medicinetype must be less than 25 characters",
					},	
					materialname:{
					 required:"Please enter your materialname",
					 maxlength:"Your materialname must be less than 25 characters",
					},	
                   branchcode:
				   {
					 required:"Please enter your branchcode",
					maxlength:"Your branchcode must be less than 25 characters",
				   },
				   branchname:
				   {
					 required:"Please enter your branchname",
					 },
				 				   patientname: {
					 required:"Please enter your patientname",
					 maxlength:"Your patienthname must be less than 25 characters",
				   },
				   departmentname:{
					 required:"Please enter your departmentname",
					maxlength:"Your departmentname must be less than 25 characters",
				   },
				   dob:{
					 required:"Please enter your branchname"
					
				   },
				   fromdate:{
					 required:"Please enter your starting Date"
					
				   },
				   todate:{
					 required:"Please enter your ending Date"
					
				   },
				   age: {
					 required:"Please enter your  age",
					
				   },
				   gender:{
					 required:"Please enter your gender",
					 	  },
				   religion:{
					 required:"Please enter your  religion",
					  },
				   otherreligion:{
					 required:"Please enter your  otherreligion",
					 maxlength:"Your otherreligion must be less than 25 characters",
				   },
				   address:{
					 required:"Please enter your  address",
					maxlength:"Your  address must be less than 25 characters",
				   },
				   address2:{
					 required:"Please enter your  address",
					maxlength:"Your  address must be less than 25 characters",
				   },
				   mobileno:{
					 required:"Please enter your mobileno",
					 maxlength:"Your mobileno must be less than 12 numbers",
				   },
				   pincode:{
					 required:"Please enter your pincode",
					 maxlength:"Your mobileno must be less than 12 numbers",
				   },
				   telno:{
					 required:"Please enter your telno",
					maxlength:"Your telno must be less than 12 numbers",
				   },
				   registerno:
				   {
					 required:"Please enter your registerno",
					maxlength:"Your registerno must be less than 12 numbers",
				   },
				   role:
				   {
					 required:"Please select your role",
				   },
				   clinicname:
				   {
					  required:"Please enter your clinicname",
					 maxlength:"Your clinicname must be less than 25 characters",
				   },
				   clinicno:
				   {
					    required:"Please enter your clinicno",
					    maxlength:"Your registerno must be less than 12 numbers",
				   },
				   city:
				   {
					  required:"Please enter your city",
					  maxlength:"Your clinicname must be less than 25 characters",
				   },
                    email: "Please enter a valid email address",
					 email1: "Please enter a valid email address",
					message: "Please enter message",
                    desc: {
					 required:"Please Enter Your Queries",
					  minlength: "Your Lastname must be more than 100 characters",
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