<!DOCTYPE html>

<html>

<head>
        
    <meta charset="utf-8" />
    <title>AFRICRED | RAPPORT</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{asset('assets/images/favicon.png')}}">
    
    <link href="{{asset('assets/libs/select2/css/select2.min.css')}}" rel="stylesheet" type="text/css" />

    <!-- DataTables -->
    <link href="{{asset('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('assets/libs/datatables.net-select-bs4/css//select.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />

    <!-- Responsive datatable examples -->
    <link href="{{asset('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css')}}" rel="stylesheet" type="text/css" />  

    <!-- Bootstrap Css -->
    <link href="{{asset('assets/css/bootstrap.min.css')}}" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{asset('assets/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{asset('assets/css/app.min.css')}}" id="app-style" rel="stylesheet" type="text/css" />
    
    <style>
        .tables{
          border: 1px solid black;
          border-collapse: collapse;
          border-spacing: 30px;
        }
       
        
        .thead, th, td {
          padding-top: 10px;
          padding-bottom: 20px;
          padding-left: 10px;
          padding-right: 20px;
          
          border: 1px solid black;
          border-collapse: collapse;
          border-spacing: 30px;
          
        }
        
      
        .input{
            border:0;
            border-color: transparent;
            
        }
        
        .ligne{
            line-height: 23px;
            word-spacing: 2px;
        }
        
        .first{
            border-top: 1px solid #fff;
            border-left: 1px solid #fff;
           
        }
        
    
        
        
        
        
    </style>
    

</head>

<body data-keep-enlarged="true" class="vertical-collpsed">
        <!-- Loader -->
        <div id="web">
            <div id="preloader">
                <div id="status">
                    <div class="spinner">
                        <i class="ri-loader-line spin-icon"></i>
                    </div>
                </div>
            </div>
        </div>
        @include('layouts.header')

		@include('layouts.left_sidebar')
		
         

<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">
        <div class="row" >
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <div class="col-xl-2"><a href="{{URL::previous()}}" class="btn  btn-primary waves-effect waves-light"><i class="ri-arrow-go-back-fill"></i></a></div>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0" id="web">
                           
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->
        <div class="container mt-3 mb-4" style=" border:1px solid white; background-color: white; color: black;">
            <div class="row mt-4 mb-4">
                <div class="col-1"></div>
                <div class="col-md-2 ">
                    <img src="{{asset('assets/images/logo-benso.png')}}">
                </div>
                
                <div class="col-md-7 mt-2 ">
                   <H6 class="text-center">CAISSE D’ÉPARGNE ET DE CRÉDIT RECA DONKASIGUI DE BENSO <br><br>
                        Agréée suivant Décision N°0100075 MEF-SG du 20 juillet 2001 Bamako-Mali
                    </H6>
                </div>
                
            </div>
            
            <div class="row mb-4">
                <div class="col-1"></div>
                
                
                <div class="col-md-10 mt-5 ">
                  <H6 class="ligne"><b> CEC-BENSO N°0100075 MEF-SG DU 20 JUILLET 2001 <br><br>
                DONNÉES DU MOIS
                @if($trimestre == 'TRIMESTRE 1')
                DE JANVIER, FÉVRIER ET MARS  
                @elseif($trimestre == 'TRIMESTRE 2')
                D'AVRIL, MAI ET JUIN
                @elseif($trimestre == 'TRIMESTRE 3')
                DE JUILLET, AOÛT ET SEPTEMBRE
                @elseif($trimestre == 'TRIMESTRE 4')
                D'OCTOBRE, NOVEMBRE ET DÉCEMBRE
                @endif {{ $annee }}
               
                DU RAPPORT À FOURNIR AUX AUTORITÉS DE TUTELLE À LA DATE DU  {{(new DateTime($date_fin))->format('d/m/Y')}}<br><br>
                
                1-DONNÉES GÉNÉRALES
                </b> </H6>

                </div>
                
            </div>
            
           
           <div class="row">
            <div class="col-1"></div>
            <div class="col-md-10 text-center mt-2 mb-2" style="background-color: gray;">
                <h6 class="mt-2 ligne"><b>INDICATEURS DU {{(new DateTime($date_debut))->format('d/m/Y')}} AU {{(new DateTime($date_fin))->format('d/m/Y')}} </b></h6><br>
                <h6><b>Tableau n°1 : Nombre de membres, b&eacute;n&eacute;ficiaires ou clients (unit&eacute;s)</b> </h6>
            </div>
           </div>
            
            
           

            <div class="row mt-4">  
                <div class="col-1"></div>
                <div class="col-md-10">
                    <table  class="tables dt-responsive nowrap w-100  text-black" style="font-size: 17px;" >
                        <thead class="thead-light ">
                            <tr class="text-center">
                                <th colspan="3" class="first"></th>
                                <th colspan="1" >Trimestre<br> (T-1)</th>
                                <th colspan="1" >Trimestre<br> (T)</th>
                                <th colspan="1" >Variation<br> (%)</th>
                            </tr>
                            <tr class="text-center">
                                
                                <th colspan="3" >Indicateurs</th>
                                <th colspan="1">{{(new DateTime($t_1))->format('m-Y')}}</th>
                                <th colspan="1">{{(new DateTime($date_fin))->format('m-Y')}}</th>
                                <th colspan="1">Situation T</th>
                            </tr>
                        </thead>
                        <tbody >
                            <tr>
                               
                                <td colspan="3" >
                                    Nombre total de membres, b&eacute;n&eacute;ficiaires ou clients <br>
                                    Les groupements sont comptés sur base unitaire (1)+(2)
                                </td>
                                @include('reporting._cellules', ['v' => $ind['clients']])
                            </tr>
                            <tr>
                               
                                <td colspan="3">
                                    Nombre de personnes physiques non membre d'un <br> 
                                    Groupement (1) = (a)+(b) <br>
                                   
                                </td>
                                @include('reporting._cellules', ['v' => $ind['physiques']])
                            </tr>
                            <tr>
                               
                                <td colspan="3" class="text-center">
                                    . Hommes (a) <br>
                                   
                                </td>
                                @include('reporting._cellules', ['v' => $ind['hommes']])
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3" class="text-center">
                                    . Femmes (b) <br>
                                   
                                </td>
                                @include('reporting._cellules', ['v' => $ind['femmes']])
                            </tr>
                            <tr>
                               
                                <td colspan="3">
                                    Nombre de personnes morales <br> 
                                    (groupement de personnes physiques, entreprises, associations etc.) (2) <br>
                                   
                                </td>
                                
                                @include('reporting._cellules', ['v' => $ind['morales']])
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3">
                                    Nombre de groupement de personnes physiques bénéficaires
                                   
                                </td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="7" value="0,00 %" style="text-align:center; color:#696969;"></td>
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3">
                                    Nombre total des membres de groupements des personnes physiques bénéficaires (3) = (c)+(d)
                                   
                                </td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="7" value="0,00 %" style="text-align:center; color:#696969;"></td>
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3" class="text-center">
                                    . Hommes (c) <br>
                                   
                                </td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="7" value="0,00 %" style="text-align:center; color:#696969;"></td>
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3" class="text-center">
                                    . Femmes (d) <br>
                                   
                                </td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="7" value="0,00 %" style="text-align:center; color:#696969;"></td>
                               
                            </tr>
                        </tbody>
                        
                    </table>
                </div>
            </div>
            
            
            
        
        
        <div class="text-center">
           
            <p style="font-size: 12px; color: black">Agréée suivant Décision N°0100075 MEF-SG du 20 juillet 2001 Bamako-Mali<br>
                                                                        Siège social à Kanadjiguila //20-20-05-66/83-88-88-04
                                                                        </p>
        </div>
    </div>
        
    <!--================================================================================================================================    -->
    
    
    <div class="container mt-4 mb-4" style=" border:1px solid white; background-color: white; color: black;">
            <div class="row mt-3 mb-4">
                <div class="col-1"></div>
                <div class="col-md-2 ">
                    <img src="{{asset('assets/images/logo-benso.png')}}">
                </div>
                
                <div class="col-md-7 mt-2 ">
                   <H6 class="text-center">CAISSE D’ÉPARGNE ET DE CRÉDIT RECA DONKASIGUI DE BENSO <br><br>
                        Agréée suivant Décision N°0100075 MEF-SG du 20 juillet 2001 Bamako-Mali
                    </H6>
                </div>
                
            </div>
           <div class="row">
            <div class="col-1"></div>
            <div class="col-md-10 text-center mt-2 mb-2" style="background-color: gray;">
                <h6 class="mt-2"><b>Tableau n°2 : Effectif des dirigeants et du personnel employé (en unit&eacute;)</b> </h6>
            </div>
           </div>
            
            <div class="row mt-4">  
                <div class="col-1"></div>
                <div class="col-md-10">
                    <table  class="tables dt-responsive th thead nowrap w-100  text-black" style="font-size: 17px;">
                        <thead class="thead-light">
                            <tr class="text-center">
                                <th colspan="3" class="first"></th>
                                <th colspan="1">Trimestre<br> (T-1)</th>
                                <th colspan="1">Trimestre<br> (T)</th>
                                <th colspan="1">Variation<br> (%)</th>
                            </tr>
                            <tr class="text-center">
                                
                                <th colspan="3">Indicateurs</th>
                                <th colspan="1">{{(new DateTime($t_1))->format('m-Y')}}</th>
                                <th colspan="1">{{(new DateTime($date_fin))->format('m-Y')}}</th>
                                <th colspan="1">Situation T</th>

                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                               
                                <td colspan="3">Nombre de membres du CA ou de l'organe équivalent</td>
                                
                                @include('reporting._cellules', ['v' => $ind['ca']])
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3">Nombre de membres de conseil de surveillance</td>
                                @include('reporting._cellules', ['v' => $ind['surveillants']])
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3">Nombre de membres du comité de crédit</td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="7" value="0,00 %" style="text-align:center; color:#696969;"></td>
                               
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3">Nombre de membres des autres comités créer par le SFD</td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="7" value="0,00 %" style="text-align:center; color:#696969;"></td>
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3">Effectif total des employés</td>
                                @include('reporting._cellules', ['v' => $ind['employes']])
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3">Dirigeants (fonction de direction ou gérance) dont (1)</td>
                                @include('reporting._cellules', ['v' => $ind['ca']])
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3" class="text-center">- Nationaux</td>
                                @include('reporting._cellules', ['v' => $ind['ca']])
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3" class="text-center">- Personnel expatrié</td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="7" value="0,00 %" style="text-align:center; color:#696969;"></td>
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3">Autres employés (2) = a+b+c</td>
                                
                                @include('reporting._cellules', ['v' => $ind['agents']])
                               
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3" class="text-center">. Agents permanents (a)</td>
                                @include('reporting._cellules', ['v' => $ind['agents']])
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3" class="text-center">. Agents contractuels (b)</td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="7" value="0,00 %" style="text-align:center; color:#696969;"></td>
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3" class="text-center">. Personnel expatrié (c)</td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="7" value="0,00 %" style="text-align:center; color:#696969;"></td>
                               
                            </tr>   
                            
                        </tbody>
                        
                    </table>
                </div>
            </div>
            
           
        
        
       
        
        <div class="row ml-2 ">
            <div class="col-1"></div>
            <div class="col-md-8 mb-5">
            <h5><b><u></u></b></h5> 
            </div>
            <div class=" col-md-2 mb-5">
                <h5> <b><u> </u></b></h5> 
            </div>
        </div>
        
        <div class="mt-2"></div>
        <div class="text-center mt-4 ">
           
            <p style="font-size: 12px; color: black">Agréée suivant Décision N°0100075 MEF-SG du 20 juillet 2001 Bamako-Mali<br>
                                                                        Siège social à Kanadjiguila //20-20-05-66/83-88-88-04
                                                                        </p>
        </div>
    </div>
    
     <!--================================================================================================================================    -->
     
     
    <div class="container mt-4 mb-4" style=" border:1px solid white; background-color: white; color: black;">
            <div class="row mt-3 mb-4">
                <div class="col-1"></div>
                <div class="col-md-2 ">
                    <img src="{{asset('assets/images/logo-benso.png')}}">
                </div>
                
                <div class="col-md-7 mt-2 ">
                   <H6 class="text-center">CAISSE D’ÉPARGNE ET DE CRÉDIT RECA DONKASIGUI DE BENSO <br><br>
                        Agréée suivant Décision N°0100075 MEF-SG du 20 juillet 2001 Bamako-Mali
                    </H6>
                </div>
                
            </div>
         
            <div class="row">
            <div class="col-1"></div>
            <div class="col-md-10 text-center mt-2 mb-2" style="background-color: gray;">
                <h6 class="mt-2"><b>Tableau n°3 : Nombre de déposants</b> </h6>
            </div>
           </div>
            
            <div class="row mt-4">  
                <div class="col-1"></div>
                <div class="col-md-10">
                    <table  class="tables dt-responsive th thead nowrap w-100  text-black mb-3" style="font-size: 17px;">
                        <thead class="thead-light">
                            <tr class="text-center">
                                <th colspan="3" class="first"></th>
                                <th colspan="1">Trimestre<br> (T-1)</th>
                                <th colspan="1">Trimestre<br> (T)</th>
                                <th colspan="1">Variation<br> (%)</th>
                            </tr>
                            <tr class="text-center">
                                
                                <th colspan="3">Indicateurs</th>
                                <th colspan="1">{{(new DateTime($t_1))->format('m-Y')}}</th>
                                <th colspan="1">{{(new DateTime($date_fin))->format('m-Y')}}</th>
                                <th colspan="1">Situation T</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                               
                                <td colspan="3">Nombre total de déposants (1) + (2)</td>
                                @include('reporting._cellules', ['v' => $ind['deposants']])  
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3">
                                    Nombre de déposants personnes physiques non membre d'un
                                    groupement (1) = (a)+(b)
                                </td>
                                @include('reporting._cellules', ['v' => $ind['deposants_p']])  
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3" class="text-center">. Hommes (a)</td>
                                @include('reporting._cellules', ['v' => $ind['deposants_h']])  
                               
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3" class="text-center">. Femmes (b)</td>
                                @include('reporting._cellules', ['v' => $ind['deposants_f']])  
                               
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3">
                                    Nombre de déposants personnes morales  
                                    (groupement de personnes physiques, entreprises, associations etc.) (2) <br>
                                   
                                </td>
                                @include('reporting._cellules', ['v' => $ind['deposants_m']])  
                               
                            </tr>
                            
                        </tbody>
                        
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-1"></div>
                <div class="col-md-10 text-center mt-2 mb-2" style="background-color: gray;">
                    <h6 class="mt-2"><b>Tableau n°4 : Nombre de crédits en cours</b> </h6>
                </div>
           </div>

            <div class="row mt-4">  
                <div class="col-1"></div>
                <div class="col-md-10">
                    <table  class="tables dt-responsive th thead nowrap w-100  text-black" style="font-size: 17px;">
                        <thead class="thead-light">
                            <tr class="text-center">
                                <th colspan="3" class="first"></th>
                                <th colspan="1">Trimestre<br> (T-1)</th>
                                <th colspan="1">Trimestre<br> (T)</th>
                                <th colspan="1">Variation<br> (%)</th>
                            </tr>
                            <tr class="text-center">
                                
                                <th colspan="3">Indicateurs</th>
                                <th colspan="1">{{(new DateTime($t_1))->format('m-Y')}}</th>
                                <th colspan="1">{{(new DateTime($date_fin))->format('m-Y')}}</th>
                                <th colspan="1">Situation T</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                               
                                <td colspan="3">Nombre de crédits encours (1) + (2)</td>
                                @include('reporting._cellules', ['v' => $ind['credits']])     
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3">
                                    Nombre de crédits encours sur les personnes physiques non membre d'un
                                    groupement (1) = (a)+(b)
                                </td>
                                @include('reporting._cellules', ['v' => $ind['credits_p']])    
                            </tr>
                            <tr>
                               
                                <td colspan="3" class="text-center">. Nombre de crédits encours sur les hommes (a)</td>
                                @include('reporting._cellules', ['v' => $ind['credits_h']])   
                               
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3" class="text-center">. Nombre de crédits encours sur les femmes (b)</td>
                                @include('reporting._cellules', ['v' => $ind['credits_f']])    
                               
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3">
                                    Nombre de crédits encours sur les personnes morales 
                                    (groupement de personnes physiques, entreprises, associations etc.) (2) <br>
                                   
                                </td>
                                @include('reporting._cellules', ['v' => $ind['credits_m']])    
                               
                            </tr>
                            
                        </tbody>
                        
                    </table>
                </div>
            </div> 
         
        
            
      
        <div class="mt-2"></div>
        <div class="text-center mt-4 ">
           
            <p style="font-size: 12px; color: black">Agréée suivant Décision N°0100075 MEF-SG du 20 juillet 2001 Bamako-Mali<br>
                                                                        Siège social à Kanadjiguila //20-20-05-66/83-88-88-04
                                                                        </p>
        </div>
    </div>
    
    <!--==================================================================================================================-->
    
    
    <div class="container mt-3 mb-4" style=" border:1px solid white; background-color: white; color: black;">
            <div class="row mt-4 mb-4">
                <div class="col-1"></div>
                <div class="col-md-2 ">
                    <img src="{{asset('assets/images/logo-benso.png')}}">
                </div>
                
                <div class="col-md-7 mt-2 ">
                   <H6 class="text-center">CAISSE D’ÉPARGNE ET DE CRÉDIT RECA DONKASIGUI DE BENSO <br><br>
                        Agréée suivant Décision N°0100075 MEF-SG du 20 juillet 2001 Bamako-Mali
                    </H6>
                </div>
                
            </div>
            <div class="row">
                <div class="col-1"></div>
                <div class="col-md-10 text-center mt-2 mb-2" style="background-color: gray;">
                    <h6 class="mt-2"><b>Tableau n°5 : Répartition des crédits selon leur objet (en millier de FCFA)</b> </h6>
                </div>
           </div>
          
            
            <div class="row mt-4">  
                <div class="col-1"></div>
                <div class="col-md-10">
                    <table  class="tables dt-responsive th thead nowrap w-100  text-black mb-3" style="font-size: 17px;">
                        <thead class="thead-light">
                            <tr class="text-center">
                                <th colspan="3" class="first"></th>
                                <th colspan="1">Trimestre<br> (T-1)</th>
                                <th colspan="1">Trimestre<br> (T)</th>
                                <th colspan="1">Variation<br> (%)</th>
                            </tr>
                            <tr class="text-center">
                                
                                <th colspan="3">Indicateurs</th>
                                <th colspan="1">{{(new DateTime($t_1))->format('m-Y')}}</th>
                                <th colspan="1">{{(new DateTime($date_fin))->format('m-Y')}}</th>
                                <th colspan="1">Situation T</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                               
                                <td colspan="3">Crédits immobiliers</td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="12" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="12" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="7" value="0,00 %" style="text-align:center; color:#696969;"></td>
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3">Crédits équipements</td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="12" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="12" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="7" value="0,00 %" style="text-align:center; color:#696969;"></td>
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3" >Crédits à la consommation</td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="12" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="12" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="7" value="0,00 %" style="text-align:center; color:#696969;"></td>
                               
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3" >Crédits de trésorerie</td>
                                @include('reporting._cellules', ['v' => $ind['montant_tresorerie'], 'montant' => true])   
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3">Autres crédits</td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="12" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="12" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="7" value="0,00 %" style="text-align:center; color:#696969;"></td>
                               
                            </tr>
                            
                        </tbody>
                        
                    </table>
                </div>
            </div>
            <div class="row">
                <div class="col-1"></div>
                <div class="col-md-10 text-center mt-2 mb-2" style="background-color: gray;">
                    <h6 class="mt-2"><b>Tableau n°6 : Nombre de crédits en soufrance</b> </h6>
                </div>
           </div>
            
            
            <div class="row mt-4">  
                <div class="col-1"></div>
                <div class="col-md-10">
                    <table  class="tables dt-responsive th thead nowrap w-100  text-black" style="font-size: 17px;">
                        <thead class="thead-light">
                            <tr class="text-center">
                                <th colspan="3" class="first"></th>
                                <th colspan="1">Trimestre<br> (T-1)</th>
                                <th colspan="1">Trimestre<br> (T)</th>
                                <th colspan="1">Variation<br> (%)</th>
                            </tr>
                            <tr class="text-center">
                                
                                <th colspan="3">Indicateurs</th>
                                <th colspan="1">{{(new DateTime($t_1))->format('m-Y')}}</th>
                                <th colspan="1">{{(new DateTime($date_fin))->format('m-Y')}}</th>
                                <th colspan="1">Situation T</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                               
                                <td colspan="3">Nombre de crédits en souffrance (1) + (2)</td>
                                @include('reporting._cellules', ['v' => $ind['souffrance']])   
                            </tr>
                            <tr>
                               
                                <td colspan="3">
                                    Nombre de crédits en souffrance sur les personnes physiques non membre d'un
                                    groupement (1) = (a)+(b)
                                </td>
                                @include('reporting._cellules', ['v' => $ind['souffrance_p']]) 
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3" class="text-center">. Nombre de crédits en souffrance sur les hommes (a)</td>
                                @include('reporting._cellules', ['v' => $ind['souffrance_h']]) 
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3" class="text-center">. Nombre de crédits en souffrance sur les femmes (b)</td>
                                @include('reporting._cellules', ['v' => $ind['souffrance_f']]) 
                               
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3">
                                    Nombre de crédits en souffrance sur les personnes morales 
                                    (groupement de personnes physiques, entreprises, associations etc.) (2) <br>
                                   
                                </td>
                                @include('reporting._cellules', ['v' => $ind['souffrance_m']])  
                            </tr>
                            
                        </tbody>
                        
                    </table>
                </div>
            </div>
            
      
       
        
        <div class="mt-2"></div>
        <div class="text-center mt-4 ">
           
            <p style="font-size: 12px; color: black">Agréée suivant Décision N°0100075 MEF-SG du 20 juillet 2001 Bamako-Mali<br>
                                                                        Siège social à Kanadjiguila //20-20-05-66/83-88-88-04
                                                                        </p>
        </div>
    </div>
    
     <!--==================================================================================================================-->
    
    
    <div class="container mt-4 mb-4" style=" border:1px solid white; background-color: white; color: black;">
           <div class="row mt-4 mb-4">
                <div class="col-1"></div>
                <div class="col-md-2 ">
                    <img src="{{asset('assets/images/logo-benso.png')}}">
                </div>
                
                <div class="col-md-7 mt-5 ">
                   <H6 class="text-center">CAISSE D’ÉPARGNE ET DE CRÉDIT RECA DONKASIGUI DE BENSO <br><br>
                        Agréée suivant Décision N°0100075 MEF-SG du 20 juillet 2001 Bamako-Mali
                    </H6>
                </div>
                
            </div>
         
           <div class="row">
                <div class="col-1"></div>
                <div class="col-md-10 text-center mt-2 mb-2" style="background-color: gray;">
                    <h6 class="mt-2"><b>Tableau n°7 : Indicateurs sur la surveillance</b> </h6>
                </div>
           </div>
            
            <div class="row mt-4 mb-4">  
                <div class="col-1"></div>
                <div class="col-md-10">
                    <table  class="tables dt-responsive th thead nowrap w-100  text-black mb-2" style="font-size: 17px;">
                        <thead class="thead-light">
                            <tr class="text-center">
                                <th colspan="3" class="first"></th>
                                <th colspan="1">Trimestre<br> (T-1)</th>
                                <th colspan="1">Trimestre<br> (T)</th>
                                <th colspan="1">Variation<br> (%)</th>
                            </tr>
                            <tr class="text-center">
                                
                                <th colspan="3">Indicateurs</th>
                                <th colspan="1">{{(new DateTime($t_1))->format('m-Y')}}</th>
                                <th colspan="1">{{(new DateTime($date_fin))->format('m-Y')}}</th>
                                <th colspan="1">Situation T</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                               
                                <td colspan="3">Nombre d'institutions affilées</td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="7" value="0,00 %" style="text-align:center; color:#696969;"></td>
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3">Nombre d'institutions affilées contrôlées</td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="7" value="0,00 %" style="text-align:center; color:#696969;"></td>
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3" >Taxes de mise en oeuvre des recommandations issus de contrôle</td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="7" value="0,00 %" style="text-align:center; color:#696969;"></td>
                               
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3" >Nombre de réunions tenues par le conseil de surveillance</td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="7" value="0,00 %" style="text-align:center; color:#696969;"></td>
                               
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3">Nombre d'agences ou de points de service</td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="7" value="0,00 %" style="text-align:center; color:#696969;"></td>
                               
                            </tr>
                            <tr>
                               
                                <td colspan="3">Nombre de rapport de contrôle interne</td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="5" value="0" style="text-align:center; color:#696969;"></td>
                                <td colspan="1" class="text-center"><input class="input" type="text" size="7" value="0,00 %" style="text-align:center; color:#696969;"></td>
                               
                            </tr>
                            
                        </tbody>
                        
                    </table>
                    
                    (*) &nbsp; À renseinger par les structures faitières des institutions mutualistes ou coopératives d'épargne et de crédit.<br>
                    (**) À renseinger par les institutions non mutualistes.
                </div>
            </div>
            
            
            
            
        <div class="row ml-2 mt-5 mb-3">
            <div class="col-2"></div>
            <div class="col-md-6 mb-5">
           
            </div>
            
            <div class=" col-md-4 mb-5">
                <h5>Fait à Bamako le <?php
                                    echo date('d/m/Y');
                                    ?> </h5>
            </div>
        </div>
        
        <div class="row ml-2 mt-4 mb-3">
            <div class="col-1"></div>
            <div class="col-md-2 mb-5">
            <h5><b><u>RESPONSABLE</u></b></h5>
            <img src="{{asset('assets/images/siganture.png')}}" width="135" height="135">
            </div>
            <div class="col-md-6 mb-5">
            
            </div>
            <div class=" col-md-2 mb-5">
                
            </div>
        </div>
       
       
        
    
        
        <div class="mt-2"></div>
        <div class="text-center mt-4 ">
           
            <p style="font-size: 12px; color: black">Agréée suivant Décision N°0100075 MEF-SG du 20 juillet 2001 Bamako-Mali<br>
                                                                        Siège social à Kanadjiguila //20-20-05-66/83-88-88-04
                                                                        </p>
        </div>
    </div>
    
</div>
</div>
</div>


@include('layouts.footer')

@include('layouts.script')


	</body>
</html>