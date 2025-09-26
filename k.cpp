#include <cmath>
#include <cstdio>
#include <vector>
#include <iostream>
#include <algorithm>
using namespace std;


int main() {
    /* Enter your code here. Read input from STDIN. Print output to STDOUT */  
    int n;
    int roll;
    cin>>n;
    int roll_No[n];
    int Time[n];

    for(int i=0;i<n;i++){
        
        cin>>roll_No[i];
    }
     for(int i=0;i<n;i++){
        
        cin>>Time[i];
    }
    
    cin>>roll;
    int mid=n/2;
    
    
    for(int i=0;i<mid;i++){
       if(roll_No[mid]==roll){
        
          cout<<Time[mid];
       }else if(roll_No[mid]>roll){
        mid=mid+1;
       }
       else if(roll_No[mid]<roll){
        mid=mid-1;
       }
    }
    
    return 0;
}
